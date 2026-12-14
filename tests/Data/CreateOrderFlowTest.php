<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Tests\Data;

use RobMellett\BigcommerceHttp\Data\Management\Carts\Cart;
use RobMellett\BigcommerceHttp\Data\Management\Carts\CartLineItem;
use RobMellett\BigcommerceHttp\Data\Management\Carts\CartLineItemPayload;
use RobMellett\BigcommerceHttp\Data\Management\Carts\CreateCartPayload;
use RobMellett\BigcommerceHttp\Data\Management\Checkouts\Checkout;
use RobMellett\BigcommerceHttp\Data\Management\Checkouts\CheckoutAddressPayload;
use RobMellett\BigcommerceHttp\Data\Management\Checkouts\ConsignmentLineItemPayload;
use RobMellett\BigcommerceHttp\Data\Management\Checkouts\CreateConsignmentPayload;
use RobMellett\BigcommerceHttp\Data\Management\Checkouts\CreatedOrder;
use RobMellett\BigcommerceHttp\Data\Management\Checkouts\UpdateConsignmentPayload;
use RobMellett\BigcommerceHttp\Data\Management\Payments\CreatePaymentAccessTokenPayload;
use RobMellett\BigcommerceHttp\Data\Management\Payments\Instruments\StoredCardInstrument;
use RobMellett\BigcommerceHttp\Data\Management\Payments\Payment;
use RobMellett\BigcommerceHttp\Data\Management\Payments\PaymentAccessToken;
use RobMellett\BigcommerceHttp\Data\Management\Payments\ProcessPaymentPayload;
use RobMellett\BigcommerceHttp\Facades\BigcommerceHttp;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\CreateManagementCartRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\AddManagementCheckoutBillingAddressRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\CreateManagementCheckoutConsignmentsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\CreateOrderFromCheckoutRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\UpdateManagementCheckoutConsignmentRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Payments\CreatePaymentAccessTokenRequest;
use RobMellett\BigcommerceHttp\Requests\Payments\ProcessPaymentRequest;
use RobMellett\BigcommerceHttp\Tests\TestCase;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

/**
 * The cart-to-paid-order walkthrough from the README, run against mocked BigCommerce responses.
 */
class CreateOrderFlowTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('bigcommerce-http.store_hash', 'abc123');
        config()->set('bigcommerce-http.access_token', 'token');
    }

    protected function tearDown(): void
    {
        MockClient::destroyGlobal();

        parent::tearDown();
    }

    public function test_a_cart_becomes_a_paid_order(): void
    {
        $checkoutResponse = MockResponse::make($this->fixture('Management/checkout.json'));

        $mockClient = MockClient::global([
            CreateManagementCartRequest::class => MockResponse::make($this->fixture('Management/cart.json'), 201),
            AddManagementCheckoutBillingAddressRequest::class => $checkoutResponse,
            CreateManagementCheckoutConsignmentsRequest::class => $checkoutResponse,
            UpdateManagementCheckoutConsignmentRequest::class => $checkoutResponse,
            CreateOrderFromCheckoutRequest::class => MockResponse::make($this->fixture('Management/checkout_order.json')),
            CreatePaymentAccessTokenRequest::class => MockResponse::make(['data' => ['id' => 'payment-access-token']], 201),
            ProcessPaymentRequest::class => MockResponse::make(['data' => ['id' => 'b7b1c4fd', 'transaction_type' => 'purchase', 'status' => 'success']], 202),
        ]);

        $management = BigcommerceHttp::management();

        $cart = $management->send(new CreateManagementCartRequest(new CreateCartPayload(
            lineItems: [new CartLineItemPayload(quantity: 2, productId: 123, variantId: 456)],
            customerId: 11,
            channelId: 1,
        )))->dto();
        $this->assertInstanceOf(Cart::class, $cart);

        $address = new CheckoutAddressPayload(
            email: 'jane@example.com',
            countryCode: 'AU',
            firstName: 'Jane',
            lastName: 'Doe',
            address1: '1 George St',
            city: 'Sydney',
            stateOrProvince: 'New South Wales',
            postalCode: '2000',
        );

        $management->send(new AddManagementCheckoutBillingAddressRequest($cart->id, $address));

        $checkout = $management->send(new CreateManagementCheckoutConsignmentsRequest(
            checkoutId: $cart->id,
            data: [new CreateConsignmentPayload(
                address: $address,
                lineItems: array_map(
                    fn (CartLineItem $item) => new ConsignmentLineItemPayload(itemId: $item->id, quantity: $item->quantity),
                    $cart->lineItems->physicalItems,
                ),
            )],
            queryParams: ['include' => 'consignments.available_shipping_options'],
        ))->dto();
        $this->assertInstanceOf(Checkout::class, $checkout);

        $this->assertSame([[
            'address' => [
                'first_name' => 'Jane',
                'last_name' => 'Doe',
                'email' => 'jane@example.com',
                'address1' => '1 George St',
                'city' => 'Sydney',
                'state_or_province' => 'New South Wales',
                'country_code' => 'AU',
                'postal_code' => '2000',
            ],
            'line_items' => [['item_id' => '6e193ce6-f327-4dcc-b75e-72cf6738525e', 'quantity' => 2]],
        ]], $mockClient->getLastPendingRequest()?->body()?->all());

        $consignment = $checkout->consignments[0];

        $management->send(new UpdateManagementCheckoutConsignmentRequest(
            checkoutId: $cart->id,
            consignmentId: $consignment->id,
            payload: UpdateConsignmentPayload::selectShippingOption($consignment->availableShippingOptions[0]->id),
        ));

        $this->assertSame(
            ['shipping_option_id' => $consignment->availableShippingOptions[0]->id],
            $mockClient->getLastPendingRequest()?->body()?->all(),
        );

        $order = $management->send(new CreateOrderFromCheckoutRequest($cart->id))->dto();
        $this->assertInstanceOf(CreatedOrder::class, $order);
        $this->assertSame(1234, $order->id);

        $token = $management->send(new CreatePaymentAccessTokenRequest(
            new CreatePaymentAccessTokenPayload(orderId: $order->id),
        ))->dto();
        $this->assertInstanceOf(PaymentAccessToken::class, $token);

        $payment = BigcommerceHttp::payments($token->id)->send(new ProcessPaymentRequest(new ProcessPaymentPayload(
            instrument: new StoredCardInstrument(token: 'stored-card-token'),
            paymentMethodId: 'stripe.card',
        )))->dto();

        $this->assertSame(
            ['payment' => ['instrument' => ['type' => 'stored_card', 'token' => 'stored-card-token'], 'payment_method_id' => 'stripe.card']],
            $mockClient->getLastPendingRequest()?->body()?->all(),
        );
        $this->assertSame('PAT payment-access-token', $mockClient->getLastPendingRequest()?->headers()->get('Authorization'));
        $this->assertInstanceOf(Payment::class, $payment);
        $this->assertTrue($payment->isSuccessful());
    }
}
