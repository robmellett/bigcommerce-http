<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Tests\Requests;

use PHPUnit\Framework\Attributes\DataProvider;
use RobMellett\BigcommerceHttp\Connectors\ManagementApiV2Connector;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\ArchiveOrderRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\CreateOrderRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\CreateOrderShipmentRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\DeleteOrderShipmentRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\DeleteOrderShipmentsRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderConsignmentShippingQuotesRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderConsignmentsRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderCouponsRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderFeesRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderMessagesRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderProductRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderProductsRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderShipmentRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderShipmentsCountRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderShipmentsRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderShippingAddressRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderShippingAddressesRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderShippingQuotesRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderStatusRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderStatusesRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrderTaxesRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrdersCountRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\GetOrdersRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\UpdateOrderRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\UpdateOrderShipmentRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders\UpdateOrderShippingAddressRequest;
use RobMellett\BigcommerceHttp\Tests\TestCase;
use Saloon\Enums\Method;
use Saloon\Http\Connector;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;
use Saloon\Http\Request;

/**
 * Behavioural tests for the Orders (v2) requests: each one is sent through a
 * mocked connector and the method, URL, query string and JSON body that
 * would have reached BigCommerce are asserted.
 */
class OrdersV2RequestsTest extends TestCase
{
    /**
     * @param  class-string<Request>  $class
     * @param  array<string, mixed>  $arguments
     * @param  array<string, mixed>  $expectedQuery
     * @param  array<array-key, mixed>|null  $expectedBody
     */
    #[DataProvider('requests')]
    public function test_it_sends_the_expected_request(
        string $class,
        string $connector,
        array $arguments,
        Method $expectedMethod,
        string $expectedUrl,
        array $expectedQuery,
        ?array $expectedBody,
    ): void {
        $mockClient = new MockClient([
            '*' => MockResponse::make(['data' => []], 200),
        ]);

        $connector = $this->connector($connector);
        $connector->withMockClient($mockClient);

        $connector->send(new $class(...$arguments));

        $pending = $mockClient->getLastPendingRequest();

        $this->assertInstanceOf(PendingRequest::class, $pending);
        $this->assertSame($expectedMethod, $pending->getMethod());
        $this->assertSame($expectedUrl, $pending->getUrl());
        $this->assertSame($expectedQuery, $pending->query()->all());
        $this->assertSame($expectedBody, $pending->body()?->all());
    }

    /**
     * @return array<string, array{0: class-string<Request>, 1: string, 2: array<string, mixed>, 3: Method, 4: string, 5: array<string, mixed>, 6: array<array-key, mixed>|null}>
     */
    public static function requests(): array
    {
        return [
            'GetOrdersRequest' => [GetOrdersRequest::class, 'v2', ['queryParams' => ['status_id' => 11, 'min_date_created' => '2026-01-01', 'sort' => 'date_created:desc', 'limit' => 50]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v2/orders', ['status_id' => 11, 'min_date_created' => '2026-01-01', 'sort' => 'date_created:desc', 'limit' => 50], null],
            'CreateOrderRequest' => [CreateOrderRequest::class, 'v2', ['payload' => ['customer_id' => 0, 'billing_address' => ['first_name' => 'Jane', 'last_name' => 'Doe', 'email' => 'jane@example.com', 'country_iso2' => 'AU'], 'products' => [['product_id' => 123, 'quantity' => 1]]]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v2/orders', [], ['customer_id' => 0, 'billing_address' => ['first_name' => 'Jane', 'last_name' => 'Doe', 'email' => 'jane@example.com', 'country_iso2' => 'AU'], 'products' => [['product_id' => 123, 'quantity' => 1]]]],
            'GetOrdersCountRequest' => [GetOrdersCountRequest::class, 'v2', ['queryParams' => ['min_date_created' => '2026-01-01']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v2/orders/count', ['min_date_created' => '2026-01-01'], null],
            'GetOrderRequest' => [GetOrderRequest::class, 'v2', ['orderId' => 100, 'queryParams' => ['include' => 'consignments']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v2/orders/100', ['include' => 'consignments'], null],
            'UpdateOrderRequest' => [UpdateOrderRequest::class, 'v2', ['orderId' => 100, 'payload' => ['status_id' => 2, 'staff_notes' => 'Shipped via express']], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v2/orders/100', [], ['status_id' => 2, 'staff_notes' => 'Shipped via express']],
            'ArchiveOrderRequest' => [ArchiveOrderRequest::class, 'v2', ['orderId' => 100], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v2/orders/100', [], null],
            'GetOrderProductsRequest' => [GetOrderProductsRequest::class, 'v2', ['orderId' => 100, 'queryParams' => ['limit' => 50]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v2/orders/100/products', ['limit' => 50], null],
            'GetOrderProductRequest' => [GetOrderProductRequest::class, 'v2', ['orderId' => 100, 'productId' => 123], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v2/orders/100/products/123', [], null],
            'GetOrderCouponsRequest' => [GetOrderCouponsRequest::class, 'v2', ['orderId' => 100, 'queryParams' => ['limit' => 50]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v2/orders/100/coupons', ['limit' => 50], null],
            'GetOrderTaxesRequest' => [GetOrderTaxesRequest::class, 'v2', ['orderId' => 100, 'queryParams' => ['limit' => 50]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v2/orders/100/taxes', ['limit' => 50], null],
            'GetOrderMessagesRequest' => [GetOrderMessagesRequest::class, 'v2', ['orderId' => 100, 'queryParams' => ['limit' => 50]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v2/orders/100/messages', ['limit' => 50], null],
            'GetOrderFeesRequest' => [GetOrderFeesRequest::class, 'v2', ['orderId' => 100], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v2/orders/100/fees', [], null],
            'GetOrderShippingAddressesRequest' => [GetOrderShippingAddressesRequest::class, 'v2', ['orderId' => 100, 'queryParams' => ['limit' => 50]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v2/orders/100/shipping_addresses', ['limit' => 50], null],
            'GetOrderShippingAddressRequest' => [GetOrderShippingAddressRequest::class, 'v2', ['orderId' => 100, 'shippingAddressId' => 9], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v2/orders/100/shipping_addresses/9', [], null],
            'UpdateOrderShippingAddressRequest' => [UpdateOrderShippingAddressRequest::class, 'v2', ['orderId' => 100, 'shippingAddressId' => 9, 'payload' => ['street_1' => '1 Example St', 'city' => 'Melbourne', 'zip' => '3000']], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v2/orders/100/shipping_addresses/9', [], ['street_1' => '1 Example St', 'city' => 'Melbourne', 'zip' => '3000']],
            'GetOrderShippingQuotesRequest' => [GetOrderShippingQuotesRequest::class, 'v2', ['orderId' => 100, 'shippingAddressId' => 9], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v2/orders/100/shipping_addresses/9/shipping_quotes', [], null],
            'GetOrderConsignmentsRequest' => [GetOrderConsignmentsRequest::class, 'v2', ['orderId' => 100, 'queryParams' => ['include' => 'line_items']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v2/orders/100/consignments', ['include' => 'line_items'], null],
            'GetOrderConsignmentShippingQuotesRequest' => [GetOrderConsignmentShippingQuotesRequest::class, 'v2', ['orderId' => 100, 'consignmentId' => 8], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v2/orders/100/consignments/shipping/8/shipping_quotes', [], null],
            'GetOrderShipmentsRequest' => [GetOrderShipmentsRequest::class, 'v2', ['orderId' => 100, 'queryParams' => ['limit' => 50]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v2/orders/100/shipments', ['limit' => 50], null],
            'CreateOrderShipmentRequest' => [CreateOrderShipmentRequest::class, 'v2', ['orderId' => 100, 'payload' => ['order_address_id' => 9, 'tracking_number' => 'TRACK123', 'shipping_provider' => 'auspost', 'items' => [['order_product_id' => 194, 'quantity' => 1]]]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v2/orders/100/shipments', [], ['order_address_id' => 9, 'tracking_number' => 'TRACK123', 'shipping_provider' => 'auspost', 'items' => [['order_product_id' => 194, 'quantity' => 1]]]],
            'DeleteOrderShipmentsRequest' => [DeleteOrderShipmentsRequest::class, 'v2', ['orderId' => 100], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v2/orders/100/shipments', [], null],
            'GetOrderShipmentsCountRequest' => [GetOrderShipmentsCountRequest::class, 'v2', ['orderId' => 100], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v2/orders/100/shipments/count', [], null],
            'GetOrderShipmentRequest' => [GetOrderShipmentRequest::class, 'v2', ['orderId' => 100, 'shipmentId' => 5], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v2/orders/100/shipments/5', [], null],
            'UpdateOrderShipmentRequest' => [UpdateOrderShipmentRequest::class, 'v2', ['orderId' => 100, 'shipmentId' => 5, 'payload' => ['tracking_number' => 'TRACK456']], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v2/orders/100/shipments/5', [], ['tracking_number' => 'TRACK456']],
            'DeleteOrderShipmentRequest' => [DeleteOrderShipmentRequest::class, 'v2', ['orderId' => 100, 'shipmentId' => 5], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v2/orders/100/shipments/5', [], null],
            'GetOrderStatusesRequest' => [GetOrderStatusesRequest::class, 'v2', [], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v2/order_statuses', [], null],
            'GetOrderStatusRequest' => [GetOrderStatusRequest::class, 'v2', ['statusId' => 11], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v2/order_statuses/11', [], null],
        ];
    }

    private function connector(string $name): Connector
    {
        return match ($name) {
            'v2' => new ManagementApiV2Connector(storeHash: 'abc123', accessToken: 'token'),
        };
    }
}
