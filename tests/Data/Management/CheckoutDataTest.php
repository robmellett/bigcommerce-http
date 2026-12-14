<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Tests\Data\Management;

use RobMellett\BigcommerceHttp\Connectors\ManagementApiConnector;
use RobMellett\BigcommerceHttp\Data\Management\Checkouts\AddressCustomField;
use RobMellett\BigcommerceHttp\Data\Management\Checkouts\Checkout;
use RobMellett\BigcommerceHttp\Data\Management\Checkouts\CheckoutAddressPayload;
use RobMellett\BigcommerceHttp\Data\Management\Checkouts\ConsignmentLineItemPayload;
use RobMellett\BigcommerceHttp\Data\Management\Checkouts\CreateConsignmentPayload;
use RobMellett\BigcommerceHttp\Data\Management\Checkouts\CreatedOrder;
use RobMellett\BigcommerceHttp\Data\Management\Checkouts\UpdateCheckoutPayload;
use RobMellett\BigcommerceHttp\Data\Management\Checkouts\UpdateConsignmentPayload;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\AddManagementCheckoutBillingAddressRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\CreateManagementCheckoutConsignmentsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\CreateOrderFromCheckoutRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\GetManagementCheckoutRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\UpdateManagementCheckoutConsignmentRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\UpdateManagementCheckoutRequest;
use RobMellett\BigcommerceHttp\Tests\TestCase;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

class CheckoutDataTest extends TestCase
{
    private const string CHECKOUT_ID = 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b';

    public function test_a_checkout_response_becomes_a_checkout(): void
    {
        [$connector] = $this->connectorReturning('Management/checkout.json');

        $checkout = $connector->send(new GetManagementCheckoutRequest(self::CHECKOUT_ID))->dto();

        $this->assertInstanceOf(Checkout::class, $checkout);
        $this->assertSame(self::CHECKOUT_ID, $checkout->id);
        $this->assertNull($checkout->orderId);
        $this->assertFalse($checkout->hasOrder());
        $this->assertSame(120.0, $checkout->grandTotal);
        $this->assertSame(10.91, $checkout->taxTotal);
        $this->assertSame(100.0, $checkout->subtotalExTax);
        $this->assertSame(10.0, $checkout->shippingCostTotalIncTax);
        $this->assertSame('Please leave at the door', $checkout->customerMessage);
        $this->assertSame('GST', $checkout->taxes[0]->name);
        $this->assertSame('SAVE10', $checkout->coupons[0]->code);
        $this->assertSame('3', $checkout->coupons[0]->id);
        $this->assertSame('2026-12-01T03:25:00+00:00', $checkout->updatedTime?->format(DATE_ATOM));

        $this->assertSame(11, $checkout->cart->customerId);
        $this->assertSame('AUD', $checkout->cart->currencyCode);
        $this->assertSame(110.0, $checkout->cart->cartAmountIncTax);
        $this->assertSame(100.0, $checkout->cart->cartAmountExTax);
        $this->assertSame(123, $checkout->cart->lineItems->physicalItems[0]->productId);
        $this->assertTrue($checkout->cart->lineItems->giftCertificates[0]->isTaxable);

        $billing = $checkout->billingAddress;
        $this->assertNotNull($billing);
        $this->assertSame('5f3e1c9a7b2d4', $billing->id);
        $this->assertSame('Jane', $billing->firstName);
        $this->assertNull($billing->company);
        $this->assertSame('AU', $billing->countryCode);
        $this->assertSame('VIC', $billing->stateOrProvinceCode);
        $this->assertSame('field_25', $billing->customFields[0]->fieldId);

        $consignment = $checkout->consignments[0];
        $this->assertSame('5f3e1d2b8c4e1', $consignment->id);
        $this->assertSame('3000', $consignment->address?->postalCode);
        $this->assertCount(2, $consignment->availableShippingOptions);
        $this->assertSame('1-2 business days', $consignment->availableShippingOptions[1]->transitTime);
        $this->assertSame('4dcbf24f457dd67d5f89bcf374e0bc9b', $consignment->selectedShippingOption?->id);
        $this->assertSame(10.0, $consignment->selectedShippingOption?->cost);
        $this->assertNull($consignment->selectedShippingOption?->imageUrl);
        $this->assertSame(9.09, $consignment->shippingCostExTax);
        $this->assertSame('FREESHIP', $consignment->couponDiscounts[0]->code);
        $this->assertSame(['6e193ce6-f327-4dcc-b75e-72cf6738525e'], $consignment->lineItemIds);
    }

    public function test_a_checkout_without_billing_address_or_consignments_still_hydrates(): void
    {
        $checkout = Checkout::fromArray([
            'id' => self::CHECKOUT_ID,
            'cart' => ['id' => self::CHECKOUT_ID, 'currency' => ['code' => 'USD'], 'line_items' => []],
            'consignments' => [],
            'order_id' => '1234',
        ]);

        $this->assertNull($checkout->billingAddress);
        $this->assertSame([], $checkout->consignments);
        $this->assertSame(1234, $checkout->orderId);
        $this->assertTrue($checkout->hasOrder());
        $this->assertNull($checkout->customerMessage);
        $this->assertSame(0.0, $checkout->grandTotal);
    }

    public function test_it_sends_a_billing_address_payload(): void
    {
        [$connector, $mockClient] = $this->connectorReturning('Management/checkout.json');

        $response = $connector->send(new AddManagementCheckoutBillingAddressRequest(self::CHECKOUT_ID, $this->address()));

        $this->assertSame([
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
            'address1' => '1 Example St',
            'city' => 'Melbourne',
            'state_or_province' => 'Victoria',
            'state_or_province_code' => 'VIC',
            'country_code' => 'AU',
            'postal_code' => '3000',
            'custom_fields' => [['field_id' => 'field_25', 'field_value' => 'Leave at reception']],
        ], $mockClient->getLastPendingRequest()?->body()?->all());
        $this->assertInstanceOf(Checkout::class, $response->dto());
    }

    public function test_it_sends_a_list_of_consignment_payloads(): void
    {
        [$connector, $mockClient] = $this->connectorReturning('Management/checkout.json');

        $connector->send(new CreateManagementCheckoutConsignmentsRequest(
            checkoutId: self::CHECKOUT_ID,
            data: [
                new CreateConsignmentPayload(
                    address: new CheckoutAddressPayload(email: 'jane@example.com', countryCode: 'AU', postalCode: '3000'),
                    lineItems: [new ConsignmentLineItemPayload(itemId: '6e193ce6-f327-4dcc-b75e-72cf6738525e', quantity: 2)],
                ),
                ['address' => ['email' => 'jane@example.com', 'country_code' => 'AU'], 'line_items' => [['item_id' => 'a1b2c3', 'quantity' => 1]]],
            ],
            queryParams: ['include' => 'consignments.available_shipping_options'],
        ));

        $pending = $mockClient->getLastPendingRequest();

        $this->assertSame([
            [
                'address' => ['email' => 'jane@example.com', 'country_code' => 'AU', 'postal_code' => '3000'],
                'line_items' => [['item_id' => '6e193ce6-f327-4dcc-b75e-72cf6738525e', 'quantity' => 2]],
            ],
            ['address' => ['email' => 'jane@example.com', 'country_code' => 'AU'], 'line_items' => [['item_id' => 'a1b2c3', 'quantity' => 1]]],
        ], $pending?->body()?->all());
        $this->assertSame(['include' => 'consignments.available_shipping_options'], $pending?->query()->all());
    }

    public function test_it_sends_consignment_and_checkout_update_payloads(): void
    {
        [$connector, $mockClient] = $this->connectorReturning('Management/checkout.json');

        $connector->send(new UpdateManagementCheckoutConsignmentRequest(
            checkoutId: self::CHECKOUT_ID,
            consignmentId: '5f3e1d2b8c4e1',
            payload: UpdateConsignmentPayload::selectShippingOption('4dcbf24f457dd67d5f89bcf374e0bc9b'),
        ));

        $this->assertSame(
            ['shipping_option_id' => '4dcbf24f457dd67d5f89bcf374e0bc9b'],
            $mockClient->getLastPendingRequest()?->body()?->all(),
        );

        $connector->send(new UpdateManagementCheckoutConsignmentRequest(
            checkoutId: self::CHECKOUT_ID,
            consignmentId: '5f3e1d2b8c4e1',
            payload: new UpdateConsignmentPayload(
                address: new CheckoutAddressPayload(email: 'jane@example.com', countryCode: 'AU', postalCode: '3001'),
                lineItems: [new ConsignmentLineItemPayload(itemId: '6e193ce6-f327-4dcc-b75e-72cf6738525e', quantity: 1)],
            ),
        ));

        $this->assertSame([
            'address' => ['email' => 'jane@example.com', 'country_code' => 'AU', 'postal_code' => '3001'],
            'line_items' => [['item_id' => '6e193ce6-f327-4dcc-b75e-72cf6738525e', 'quantity' => 1]],
        ], $mockClient->getLastPendingRequest()?->body()?->all());

        $connector->send(new UpdateManagementCheckoutRequest(self::CHECKOUT_ID, new UpdateCheckoutPayload('Please leave at the door')));

        $this->assertSame(
            ['customer_message' => 'Please leave at the door'],
            $mockClient->getLastPendingRequest()?->body()?->all(),
        );
    }

    public function test_creating_an_order_from_a_checkout_returns_the_order_id(): void
    {
        [$connector] = $this->connectorReturning('Management/checkout_order.json');

        $order = $connector->send(new CreateOrderFromCheckoutRequest(self::CHECKOUT_ID))->dto();

        $this->assertInstanceOf(CreatedOrder::class, $order);
        $this->assertSame(1234, $order->id);
    }

    private function address(): CheckoutAddressPayload
    {
        return new CheckoutAddressPayload(
            email: 'jane@example.com',
            countryCode: 'AU',
            firstName: 'Jane',
            lastName: 'Doe',
            address1: '1 Example St',
            city: 'Melbourne',
            stateOrProvince: 'Victoria',
            stateOrProvinceCode: 'VIC',
            postalCode: '3000',
            customFields: [new AddressCustomField('field_25', 'Leave at reception')],
        );
    }

    /**
     * @return array{0: ManagementApiConnector, 1: MockClient}
     */
    private function connectorReturning(string $fixture): array
    {
        $mockClient = new MockClient(['*' => MockResponse::make($this->fixture($fixture))]);
        $connector = new ManagementApiConnector(storeHash: 'abc123', accessToken: 'token');
        $connector->withMockClient($mockClient);

        return [$connector, $mockClient];
    }
}
