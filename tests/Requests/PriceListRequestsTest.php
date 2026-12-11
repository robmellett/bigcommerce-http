<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Tests\Requests;

use PHPUnit\Framework\Attributes\DataProvider;
use RobMellett\BigcommerceHttp\Connectors\ManagementApiConnector;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\CreatePriceListAssignmentsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\CreatePriceListRecordsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\CreatePriceListRequest;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\CreatePriceListsRecordsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\DeletePriceListAssignmentsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\DeletePriceListRecordRequest;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\DeletePriceListRecordsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\DeletePriceListRequest;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\DeletePriceListsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\GetPriceListAssignmentsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\GetPriceListRecordRequest;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\GetPriceListRecordsByVariantRequest;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\GetPriceListRecordsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\GetPriceListRequest;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\GetPriceListsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\SetPriceListRecordRequest;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\UpdatePriceListRequest;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\UpsertPriceListAssignmentRequest;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\UpsertPriceListRecordsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\PriceLists\UpsertPriceListsRecordsRequest;
use RobMellett\BigcommerceHttp\Tests\TestCase;
use Saloon\Enums\Method;
use Saloon\Http\Connector;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;
use Saloon\Http\Request;

/**
 * Behavioural tests for the Price Lists requests: each one is sent through a
 * mocked connector and the method, URL, query string and JSON body that
 * would have reached BigCommerce are asserted.
 */
class PriceListRequestsTest extends TestCase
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
            'GetPriceListsRequest' => [GetPriceListsRequest::class, 'v3', ['queryParams' => ['name:like' => 'Wholesale']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/pricelists', ['name:like' => 'Wholesale'], null],
            'CreatePriceListRequest' => [CreatePriceListRequest::class, 'v3', ['payload' => ['name' => 'Wholesale', 'active' => true]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/pricelists', [], ['name' => 'Wholesale', 'active' => true]],
            'DeletePriceListsRequest' => [DeletePriceListsRequest::class, 'v3', ['queryParams' => ['id:in' => '3,4']], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/pricelists', ['id:in' => '3,4'], null],
            'GetPriceListRequest' => [GetPriceListRequest::class, 'v3', ['priceListId' => 3], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/pricelists/3', [], null],
            'UpdatePriceListRequest' => [UpdatePriceListRequest::class, 'v3', ['priceListId' => 3, 'payload' => ['name' => 'Wholesale (AU)', 'active' => false]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/pricelists/3', [], ['name' => 'Wholesale (AU)', 'active' => false]],
            'DeletePriceListRequest' => [DeletePriceListRequest::class, 'v3', ['priceListId' => 3], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/pricelists/3', [], null],
            'GetPriceListRecordsRequest' => [GetPriceListRecordsRequest::class, 'v3', ['priceListId' => 3, 'queryParams' => ['currency' => 'aud', 'sku:in' => 'SM-13-RED']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/pricelists/3/records', ['currency' => 'aud', 'sku:in' => 'SM-13-RED'], null],
            'CreatePriceListRecordsRequest' => [CreatePriceListRecordsRequest::class, 'v3', ['priceListId' => 3, 'data' => [['variant_id' => 456, 'currency' => 'aud', 'price' => 18.5]]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/pricelists/3/records', [], [['variant_id' => 456, 'currency' => 'aud', 'price' => 18.5]]],
            'UpsertPriceListRecordsRequest' => [UpsertPriceListRecordsRequest::class, 'v3', ['priceListId' => 3, 'data' => [['variant_id' => 456, 'currency' => 'aud', 'price' => 17.5, 'sale_price' => 15]]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/pricelists/3/records', [], [['variant_id' => 456, 'currency' => 'aud', 'price' => 17.5, 'sale_price' => 15]]],
            'DeletePriceListRecordsRequest' => [DeletePriceListRecordsRequest::class, 'v3', ['priceListId' => 3, 'queryParams' => ['variant_id:in' => '456,457']], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/pricelists/3/records', ['variant_id:in' => '456,457'], null],
            'GetPriceListRecordsByVariantRequest' => [GetPriceListRecordsByVariantRequest::class, 'v3', ['priceListId' => 3, 'variantId' => 456, 'queryParams' => ['limit' => 50]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/pricelists/3/records/456', ['limit' => 50], null],
            'GetPriceListRecordRequest' => [GetPriceListRecordRequest::class, 'v3', ['priceListId' => 3, 'variantId' => 456, 'currencyCode' => 'USD'], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/pricelists/3/records/456/USD', [], null],
            'SetPriceListRecordRequest' => [SetPriceListRecordRequest::class, 'v3', ['priceListId' => 3, 'variantId' => 456, 'currencyCode' => 'USD', 'payload' => ['price' => 17.5, 'sale_price' => 15]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/pricelists/3/records/456/USD', [], ['price' => 17.5, 'sale_price' => 15]],
            'DeletePriceListRecordRequest' => [DeletePriceListRecordRequest::class, 'v3', ['priceListId' => 3, 'variantId' => 456, 'currencyCode' => 'USD'], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/pricelists/3/records/456/USD', [], null],
            'CreatePriceListsRecordsRequest' => [CreatePriceListsRecordsRequest::class, 'v3', ['data' => [['price_list_id' => 3, 'variant_id' => 456, 'currency' => 'aud', 'price' => 18.5]]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/pricelists/records', [], [['price_list_id' => 3, 'variant_id' => 456, 'currency' => 'aud', 'price' => 18.5]]],
            'UpsertPriceListsRecordsRequest' => [UpsertPriceListsRecordsRequest::class, 'v3', ['data' => [['price_list_id' => 3, 'variant_id' => 456, 'currency' => 'aud', 'price' => 17.5]]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/pricelists/records', [], [['price_list_id' => 3, 'variant_id' => 456, 'currency' => 'aud', 'price' => 17.5]]],
            'GetPriceListAssignmentsRequest' => [GetPriceListAssignmentsRequest::class, 'v3', ['queryParams' => ['price_list_id' => 3]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/pricelists/assignments', ['price_list_id' => 3], null],
            'CreatePriceListAssignmentsRequest' => [CreatePriceListAssignmentsRequest::class, 'v3', ['data' => [['price_list_id' => 3, 'customer_group_id' => 2, 'channel_id' => 1]]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/pricelists/assignments', [], [['price_list_id' => 3, 'customer_group_id' => 2, 'channel_id' => 1]]],
            'DeletePriceListAssignmentsRequest' => [DeletePriceListAssignmentsRequest::class, 'v3', ['queryParams' => ['price_list_id' => 3, 'customer_group_id' => 2]], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/pricelists/assignments', ['price_list_id' => 3, 'customer_group_id' => 2], null],
            'UpsertPriceListAssignmentRequest' => [UpsertPriceListAssignmentRequest::class, 'v3', ['priceListId' => 3, 'payload' => ['customer_group_id' => 2, 'channel_id' => 1]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/pricelists/3/assignments', [], ['customer_group_id' => 2, 'channel_id' => 1]],
        ];
    }

    private function connector(string $name): Connector
    {
        return match ($name) {
            'v3' => new ManagementApiConnector(storeHash: 'abc123', accessToken: 'token'),
        };
    }
}
