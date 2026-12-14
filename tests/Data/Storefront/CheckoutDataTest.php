<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Tests\Data\Storefront;

use RobMellett\BigcommerceHttp\Connectors\StorefrontApiConnector;
use RobMellett\BigcommerceHttp\Data\Storefront\Carts\CartLineItemPayload;
use RobMellett\BigcommerceHttp\Data\Storefront\Carts\UpdateCartLineItemPayload;
use RobMellett\BigcommerceHttp\Data\Storefront\Checkouts\Checkout;
use RobMellett\BigcommerceHttp\Data\Storefront\Checkouts\CheckoutAddressPayload;
use RobMellett\BigcommerceHttp\Data\Storefront\Checkouts\CheckoutCustomField;
use RobMellett\BigcommerceHttp\Data\Storefront\Checkouts\ConsignmentLineItemPayload;
use RobMellett\BigcommerceHttp\Data\Storefront\Checkouts\CreateConsignmentPayload;
use RobMellett\BigcommerceHttp\Data\Storefront\Checkouts\UpdateConsignmentPayload;
use RobMellett\BigcommerceHttp\Requests\Storefront\Checkouts\AddCheckoutBillingAddressRequest;
use RobMellett\BigcommerceHttp\Requests\Storefront\Checkouts\AddCheckoutCouponRequest;
use RobMellett\BigcommerceHttp\Requests\Storefront\Checkouts\CreateCheckoutConsignmentRequest;
use RobMellett\BigcommerceHttp\Requests\Storefront\Checkouts\GetCheckoutRequest;
use RobMellett\BigcommerceHttp\Requests\Storefront\Checkouts\UpdateCheckoutConsignmentRequest;
use RobMellett\BigcommerceHttp\Requests\Storefront\Checkouts\UpdateCheckoutLineItemRequest;
use RobMellett\BigcommerceHttp\Tests\TestCase;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

class CheckoutDataTest extends TestCase
{
    public function test_a_checkout_response_becomes_a_checkout(): void
    {
        $connector = $this->connectorReturning(MockResponse::make($this->fixture('Storefront/checkout.json')));

        $checkout = $connector->send(new GetCheckoutRequest('bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b'))->dto();

        $this->assertInstanceOf(Checkout::class, $checkout);
        $this->assertSame('bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', $checkout->id);
        $this->assertSame('bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', $checkout->cart->id);
        $this->assertSame(110.0, $checkout->cart->cartAmount);
        $this->assertNull($checkout->orderId);
        $this->assertSame(10.0, $checkout->shippingCostTotal);
        $this->assertSame(10.91, $checkout->taxTotal);
        $this->assertSame('GST', $checkout->taxes[0]->name);
        $this->assertSame(110.0, $checkout->subtotal);
        $this->assertSame(120.0, $checkout->grandTotal);
        $this->assertSame(100.0, $checkout->outstandingBalance);
        $this->assertFalse($checkout->isStoreCreditApplied);
        $this->assertSame('Please gift wrap', $checkout->customerMessage);
        $this->assertSame('$10 off', $checkout->coupons[0]->displayName);
        $this->assertSame(3, $checkout->coupons[0]->id);
        $this->assertSame('GC-123', $checkout->giftCertificates[0]->code);
        $this->assertSame('2026-11-01', $checkout->giftCertificates[0]->purchaseDate?->format('Y-m-d'));

        $billing = $checkout->billingAddress;
        $this->assertNotNull($billing);
        $this->assertSame('5f3c1a2b8e9d0', $billing->id);
        $this->assertSame('AU', $billing->countryCode);
        $this->assertSame('VIC', $billing->stateOrProvinceCode);
        $this->assertSame('field_25', $billing->customFields[0]->fieldId);
        $this->assertSame('Leave at door', $billing->customFields[0]->fieldValue);

        $consignment = $checkout->consignments[0];
        $this->assertSame('61a5c3c4e0b8f', $consignment->id);
        $this->assertSame('5f3c1a2b8e9d1', $consignment->shippingAddress?->id);
        $this->assertCount(2, $consignment->availableShippingOptions);
        $this->assertSame('1-2 days', $consignment->availableShippingOptions[1]->transitTime);
        $this->assertTrue($consignment->availableShippingOptions[0]->isRecommended);
        $this->assertSame('4dcbf24f457dd67d5f89bcf374e0bc9b', $consignment->selectedShippingOption?->id);
        $this->assertSame(10.0, $consignment->selectedShippingOption->cost);
        $this->assertSame('FREESHIP', $consignment->couponDiscounts[0]->code);
        $this->assertSame(['6e193ce6-f327-4dcc-b75e-72cf6738525e'], $consignment->lineItemIds);
    }

    public function test_a_checkout_wrapped_in_a_data_envelope_is_unwrapped(): void
    {
        $connector = $this->connectorReturning(MockResponse::make(['data' => $this->fixture('Storefront/checkout.json')]));

        $checkout = $connector->send(new AddCheckoutCouponRequest('bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', 'SAVE10'))->dto();

        $this->assertInstanceOf(Checkout::class, $checkout);
        $this->assertSame(120.0, $checkout->grandTotal);
    }

    public function test_a_new_checkout_without_addresses_or_consignments_hydrates(): void
    {
        $fixture = $this->fixture('Storefront/checkout.json');
        $fixture['billingAddress'] = null;
        $fixture['consignments'] = [];
        $fixture['orderId'] = 1042;

        $checkout = Checkout::fromArray($fixture);

        $this->assertNull($checkout->billingAddress);
        $this->assertSame([], $checkout->consignments);
        $this->assertSame(1042, $checkout->orderId);
    }

    public function test_it_sends_a_billing_address_payload_as_the_request_body(): void
    {
        $mockClient = new MockClient(['*' => MockResponse::make($this->fixture('Storefront/checkout.json'))]);
        $connector = new StorefrontApiConnector(storeDomain: 'store.example.com');
        $connector->withMockClient($mockClient);

        $response = $connector->send(new AddCheckoutBillingAddressRequest(
            checkoutId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
            payload: $this->address(),
        ));

        $this->assertSame([
            'firstName' => 'Jane',
            'lastName' => 'Doe',
            'email' => 'jane@example.com',
            'address1' => '1 Example St',
            'city' => 'Melbourne',
            'stateOrProvince' => 'Victoria',
            'stateOrProvinceCode' => 'VIC',
            'countryCode' => 'AU',
            'postalCode' => '3000',
            'customFields' => [['fieldId' => 'field_25', 'fieldValue' => 'Leave at door']],
        ], $mockClient->getLastPendingRequest()?->body()?->all());
        $this->assertInstanceOf(Checkout::class, $response->dto());
    }

    public function test_it_sends_consignment_payloads_as_the_request_body(): void
    {
        $mockClient = new MockClient(['*' => MockResponse::make($this->fixture('Storefront/checkout.json'))]);
        $connector = new StorefrontApiConnector(storeDomain: 'store.example.com');
        $connector->withMockClient($mockClient);

        $connector->send(new CreateCheckoutConsignmentRequest(
            checkoutId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
            consignments: [
                new CreateConsignmentPayload(
                    lineItems: [new ConsignmentLineItemPayload(itemId: '6e193ce6-f327-4dcc-b75e-72cf6738525e', quantity: 2)],
                    address: new CheckoutAddressPayload(countryCode: 'AU', postalCode: '3000', shouldSaveAddress: false),
                ),
                new CreateConsignmentPayload(
                    lineItems: [new ConsignmentLineItemPayload(itemId: '8d1a3b2c-1111-4c3d-9e8f-0a1b2c3d4e5f', quantity: 1)],
                    pickupMethodId: 1,
                ),
                ['lineItems' => [['itemId' => 'abc', 'quantity' => 1]], 'pickupOption' => ['pickupMethodId' => 2]],
            ],
            include: ['consignments.availableShippingOptions'],
        ));

        $pending = $mockClient->getLastPendingRequest();
        $this->assertSame(['include' => 'consignments.availableShippingOptions'], $pending?->query()->all());
        $this->assertSame([
            [
                'address' => ['countryCode' => 'AU', 'postalCode' => '3000', 'shouldSaveAddress' => false],
                'lineItems' => [['itemId' => '6e193ce6-f327-4dcc-b75e-72cf6738525e', 'quantity' => 2]],
            ],
            [
                'lineItems' => [['itemId' => '8d1a3b2c-1111-4c3d-9e8f-0a1b2c3d4e5f', 'quantity' => 1]],
                'pickupOption' => ['pickupMethodId' => 1],
            ],
            ['lineItems' => [['itemId' => 'abc', 'quantity' => 1]], 'pickupOption' => ['pickupMethodId' => 2]],
        ], $pending?->body()?->all());

        $response = $connector->send(new UpdateCheckoutConsignmentRequest(
            checkoutId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
            consignmentId: '61a5c3c4e0b8f',
            payload: new UpdateConsignmentPayload(shippingOptionId: '4dcbf24f457dd67d5f89bcf374e0bc9b'),
        ));

        $this->assertSame(
            ['shippingOptionId' => '4dcbf24f457dd67d5f89bcf374e0bc9b'],
            $mockClient->getLastPendingRequest()?->body()?->all(),
        );
        $this->assertInstanceOf(Checkout::class, $response->dto());
    }

    public function test_it_sends_a_checkout_line_item_payload_as_the_request_body(): void
    {
        $mockClient = new MockClient(['*' => MockResponse::make($this->fixture('Storefront/checkout.json'))]);
        $connector = new StorefrontApiConnector(storeDomain: 'store.example.com');
        $connector->withMockClient($mockClient);

        $connector->send(new UpdateCheckoutLineItemRequest(
            checkoutId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
            cartId: 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b',
            itemId: '6e193ce6-f327-4dcc-b75e-72cf6738525e',
            payload: new UpdateCartLineItemPayload(new CartLineItemPayload(quantity: 3, productId: 123, variantId: 456)),
        ));

        $this->assertSame(
            ['lineItem' => ['quantity' => 3, 'productId' => 123, 'variantId' => 456]],
            $mockClient->getLastPendingRequest()?->body()?->all(),
        );
    }

    private function address(): CheckoutAddressPayload
    {
        return new CheckoutAddressPayload(
            countryCode: 'AU',
            firstName: 'Jane',
            lastName: 'Doe',
            email: 'jane@example.com',
            address1: '1 Example St',
            city: 'Melbourne',
            stateOrProvince: 'Victoria',
            stateOrProvinceCode: 'VIC',
            postalCode: '3000',
            customFields: [new CheckoutCustomField('field_25', 'Leave at door')],
        );
    }

    private function connectorReturning(MockResponse $response): StorefrontApiConnector
    {
        $connector = new StorefrontApiConnector(storeDomain: 'store.example.com');
        $connector->withMockClient(new MockClient(['*' => $response]));

        return $connector;
    }
}
