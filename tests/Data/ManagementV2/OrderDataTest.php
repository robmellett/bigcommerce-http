<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Tests\Data\ManagementV2;

use RobMellett\BigcommerceHttp\Connectors\ManagementApiV2Connector;
use RobMellett\BigcommerceHttp\Data\ManagementV2\Orders\CreateOrderPayload;
use RobMellett\BigcommerceHttp\Data\ManagementV2\Orders\Order;
use RobMellett\BigcommerceHttp\Data\ManagementV2\Orders\OrderAddressPayload;
use RobMellett\BigcommerceHttp\Data\ManagementV2\Orders\OrderProduct;
use RobMellett\BigcommerceHttp\Data\ManagementV2\Orders\OrderProductOptionPayload;
use RobMellett\BigcommerceHttp\Data\ManagementV2\Orders\OrderProductPayload;
use RobMellett\BigcommerceHttp\Data\ManagementV2\Orders\OrderShippingAddress;
use RobMellett\BigcommerceHttp\Data\ManagementV2\Orders\OrderShippingAddressPayload;
use RobMellett\BigcommerceHttp\Data\ManagementV2\Orders\UpdateOrderPayload;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\CreateOrderRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderProductRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderProductsRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderShippingAddressesRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderShippingAddressRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrdersRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\UpdateOrderRequest;
use RobMellett\BigcommerceHttp\Tests\TestCase;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

class OrderDataTest extends TestCase
{
    public function test_an_order_response_becomes_an_order(): void
    {
        $connector = $this->connectorReturning(MockResponse::make($this->fixture('ManagementV2/order.json')));

        $order = $connector->send(new GetOrderRequest(orderId: 100))->dto();

        $this->assertInstanceOf(Order::class, $order);
        $this->assertSame(100, $order->id);
        $this->assertSame(11, $order->customerId);
        $this->assertSame(11, $order->statusId);
        $this->assertSame('Awaiting Fulfillment', $order->status);
        $this->assertSame('2026-12-01T03:15:42+00:00', $order->dateCreated?->format(DATE_ATOM));
        $this->assertNull($order->dateShipped);
        $this->assertSame('bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', $order->cartId);
        $this->assertSame('110.0000', $order->subtotalIncTax);
        $this->assertSame('121.0000', $order->totalIncTax);
        $this->assertSame('1.0000', $order->shippingCostTax);
        $this->assertSame('10.0000', $order->couponDiscount);
        $this->assertSame(3, $order->itemsTotal);
        $this->assertSame('AUD', $order->currencyCode);
        $this->assertSame('captured', $order->paymentStatus);
        $this->assertSame('Jane', $order->billingAddress->firstName);
        $this->assertSame('3000', $order->billingAddress->zip);
        $this->assertSame('AU', $order->billingAddress->countryIso2);
        $this->assertSame(1, $order->channelId);
        $this->assertNull($order->externalId);
        $this->assertSame('POS-0001', $order->externalOrderId);
        $this->assertSame('external', $order->orderSource);
        $this->assertFalse($order->orderIsDigital);
    }

    public function test_an_order_list_becomes_a_list_of_orders(): void
    {
        $connector = $this->connectorReturning(MockResponse::make([$this->fixture('ManagementV2/order.json')]));

        $orders = $connector->send(new GetOrdersRequest)->dto();

        $this->assertIsArray($orders);
        $this->assertCount(1, $orders);
        $this->assertInstanceOf(Order::class, $orders[0]);
    }

    public function test_an_empty_order_list_becomes_an_empty_array(): void
    {
        $connector = $this->connectorReturning(MockResponse::make('', 204));

        $this->assertSame([], $connector->send(new GetOrdersRequest)->dto());
    }

    public function test_order_products_become_order_products(): void
    {
        $fixture = $this->fixture('ManagementV2/order-products.json');
        $connector = $this->connectorReturning(MockResponse::make($fixture));

        $products = $connector->send(new GetOrderProductsRequest(orderId: 100))->dto();

        $this->assertIsArray($products);
        $this->assertCount(2, $products);

        $shirt = $products[0];
        $this->assertInstanceOf(OrderProduct::class, $shirt);
        $this->assertSame(201, $shirt->id);
        $this->assertSame(123, $shirt->productId);
        $this->assertSame(456, $shirt->variantId);
        $this->assertSame(301, $shirt->orderAddressId);
        $this->assertSame(2, $shirt->quantity);
        $this->assertSame('55.0000', $shirt->priceIncTax);
        $this->assertSame('110.0000', $shirt->totalIncTax);
        $this->assertSame('Size', $shirt->productOptions[0]->displayName);
        $this->assertSame('127', $shirt->productOptions[0]->value);

        $this->assertSame(0, $products[1]->productId);
        $this->assertNull($products[1]->variantId);

        $single = $this->connectorReturning(MockResponse::make($fixture[0]))
            ->send(new GetOrderProductRequest(orderId: 100, productId: 201))
            ->dto();

        $this->assertInstanceOf(OrderProduct::class, $single);
        $this->assertSame('SHIRT-BLU-M', $single->sku);
    }

    public function test_order_shipping_addresses_become_order_shipping_addresses(): void
    {
        $fixture = $this->fixture('ManagementV2/order-shipping-addresses.json');

        $addresses = $this->connectorReturning(MockResponse::make($fixture))
            ->send(new GetOrderShippingAddressesRequest(orderId: 100))
            ->dto();

        $this->assertIsArray($addresses);
        $this->assertInstanceOf(OrderShippingAddress::class, $addresses[0]);
        $this->assertSame(301, $addresses[0]->id);
        $this->assertSame('Flat Rate', $addresses[0]->shippingMethod);
        $this->assertSame('11.0000', $addresses[0]->costIncTax);
        $this->assertSame('Australia', $addresses[0]->shippingZoneName);

        $single = $this->connectorReturning(MockResponse::make($fixture[0]))
            ->send(new GetOrderShippingAddressRequest(orderId: 100, shippingAddressId: 301))
            ->dto();

        $this->assertInstanceOf(OrderShippingAddress::class, $single);
        $this->assertSame('1 Example St', $single->street1);
    }

    public function test_it_sends_a_create_order_payload_as_the_request_body(): void
    {
        $mockClient = new MockClient(['*' => MockResponse::make($this->fixture('ManagementV2/order.json'), 201)]);
        $connector = new ManagementApiV2Connector(storeHash: 'abc123', accessToken: 'token');
        $connector->withMockClient($mockClient);

        $address = [
            'firstName' => 'Jane',
            'lastName' => 'Doe',
            'street1' => '1 Example St',
            'city' => 'Melbourne',
            'state' => 'Victoria',
            'zip' => '3000',
            'countryIso2' => 'AU',
            'email' => 'jane@example.com',
        ];

        $response = $connector->send(new CreateOrderRequest(new CreateOrderPayload(
            billingAddress: new OrderAddressPayload(...$address),
            products: [
                OrderProductPayload::catalog(productId: 123, quantity: 2, productOptions: [
                    new OrderProductOptionPayload(id: 125, value: '127'),
                ]),
                OrderProductPayload::catalog(productId: 124, quantity: 1, variantId: 789),
                OrderProductPayload::custom(name: 'Engraving', quantity: 1, priceIncTax: 11.0, priceExTax: 10.0, sku: 'ENGRAVING'),
            ],
            shippingAddresses: [
                new OrderShippingAddressPayload(...$address, shippingMethod: 'Flat Rate'),
            ],
            customerId: 11,
            statusId: 11,
            channelId: 1,
            staffNotes: 'Gift wrap requested',
            paymentMethod: 'Manual',
            externalSource: 'POS',
            discountAmount: '5.00',
            shippingCostIncTax: '11.00',
            shippingCostExTax: '10.00',
        )));

        $expectedAddress = [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'street_1' => '1 Example St',
            'city' => 'Melbourne',
            'state' => 'Victoria',
            'zip' => '3000',
            'country_iso2' => 'AU',
            'email' => 'jane@example.com',
        ];

        $this->assertSame([
            'customer_id' => 11,
            'status_id' => 11,
            'billing_address' => $expectedAddress,
            'shipping_addresses' => [
                [...$expectedAddress, 'shipping_method' => 'Flat Rate'],
            ],
            'products' => [
                ['product_id' => 123, 'quantity' => 2, 'product_options' => [['id' => 125, 'value' => '127']]],
                ['product_id' => 124, 'variant_id' => 789, 'quantity' => 1],
                ['name' => 'Engraving', 'quantity' => 1, 'price_inc_tax' => 11.0, 'price_ex_tax' => 10.0, 'sku' => 'ENGRAVING'],
            ],
            'channel_id' => 1,
            'staff_notes' => 'Gift wrap requested',
            'payment_method' => 'Manual',
            'external_source' => 'POS',
            'discount_amount' => '5.00',
            'shipping_cost_inc_tax' => '11.00',
            'shipping_cost_ex_tax' => '10.00',
        ], $mockClient->getLastPendingRequest()?->body()?->all());
        $this->assertInstanceOf(Order::class, $response->dto());
    }

    public function test_a_guest_order_sends_customer_id_zero(): void
    {
        $payload = new CreateOrderPayload(
            billingAddress: new OrderAddressPayload(email: 'guest@example.com', zip: '3000'),
            products: [OrderProductPayload::catalog(productId: 123, quantity: 1)],
        );

        $this->assertSame(0, $payload->toArray()['customer_id']);
    }

    public function test_it_sends_only_the_fields_set_on_an_update_order_payload(): void
    {
        $mockClient = new MockClient(['*' => MockResponse::make($this->fixture('ManagementV2/order.json'))]);
        $connector = new ManagementApiV2Connector(storeHash: 'abc123', accessToken: 'token');
        $connector->withMockClient($mockClient);

        $order = $connector->send(new UpdateOrderRequest(
            orderId: 100,
            payload: new UpdateOrderPayload(statusId: 2, staffNotes: 'Shipped via express'),
        ))->dto();

        $this->assertSame(
            ['status_id' => 2, 'staff_notes' => 'Shipped via express'],
            $mockClient->getLastPendingRequest()?->body()?->all(),
        );
        $this->assertInstanceOf(Order::class, $order);
    }

    private function connectorReturning(MockResponse $response): ManagementApiV2Connector
    {
        $connector = new ManagementApiV2Connector(storeHash: 'abc123', accessToken: 'token');
        $connector->withMockClient(new MockClient(['*' => $response]));

        return $connector;
    }
}
