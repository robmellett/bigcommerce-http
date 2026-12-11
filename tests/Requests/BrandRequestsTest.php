<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Tests\Requests;

use PHPUnit\Framework\Attributes\DataProvider;
use RobMellett\BigcommerceHttp\Connectors\ManagementApiConnector;
use RobMellett\BigcommerceHttp\Requests\Management\Brands\CreateBrandMetafieldRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Brands\CreateBrandRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Brands\CreateBrandsMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Brands\DeleteBrandImageRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Brands\DeleteBrandMetafieldRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Brands\DeleteBrandRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Brands\DeleteBrandsMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Brands\DeleteBrandsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Brands\GetBrandMetafieldRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Brands\GetBrandMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Brands\GetBrandRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Brands\GetBrandsMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Brands\GetBrandsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Brands\UpdateBrandMetafieldRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Brands\UpdateBrandRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Brands\UpdateBrandsMetafieldsRequest;
use RobMellett\BigcommerceHttp\Tests\TestCase;
use Saloon\Enums\Method;
use Saloon\Http\Connector;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;
use Saloon\Http\Request;

/**
 * Behavioural tests for the Brands requests: each one is sent through a
 * mocked connector and the method, URL, query string and JSON body that
 * would have reached BigCommerce are asserted.
 */
class BrandRequestsTest extends TestCase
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
            'GetBrandsRequest' => [GetBrandsRequest::class, 'v3', ['queryParams' => ['name:like' => 'Sm', 'limit' => 250]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/brands', ['name:like' => 'Sm', 'limit' => 250], null],
            'CreateBrandRequest' => [CreateBrandRequest::class, 'v3', ['payload' => ['name' => 'Smith Journal', 'page_title' => 'Smith Journal']], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/brands', [], ['name' => 'Smith Journal', 'page_title' => 'Smith Journal']],
            'DeleteBrandsRequest' => [DeleteBrandsRequest::class, 'v3', ['queryParams' => ['id:in' => '35,36']], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/brands', ['id:in' => '35,36'], null],
            'GetBrandRequest' => [GetBrandRequest::class, 'v3', ['brandId' => 35, 'queryParams' => ['include_fields' => 'name,image_url']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/brands/35', ['include_fields' => 'name,image_url'], null],
            'UpdateBrandRequest' => [UpdateBrandRequest::class, 'v3', ['brandId' => 35, 'payload' => ['name' => 'Smith Journal Co.']], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/brands/35', [], ['name' => 'Smith Journal Co.']],
            'DeleteBrandRequest' => [DeleteBrandRequest::class, 'v3', ['brandId' => 35], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/brands/35', [], null],
            'DeleteBrandImageRequest' => [DeleteBrandImageRequest::class, 'v3', ['brandId' => 35], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/brands/35/image', [], null],
            'GetBrandMetafieldsRequest' => [GetBrandMetafieldsRequest::class, 'v3', ['brandId' => 35, 'queryParams' => ['namespace' => 'Warehouse']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/brands/35/metafields', ['namespace' => 'Warehouse'], null],
            'CreateBrandMetafieldRequest' => [CreateBrandMetafieldRequest::class, 'v3', ['brandId' => 35, 'namespace' => 'Warehouse', 'key' => 'Location', 'value' => 'A1', 'permissionSet' => 'write'], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/brands/35/metafields', [], ['namespace' => 'Warehouse', 'key' => 'Location', 'value' => 'A1', 'permission_set' => 'write']],
            'GetBrandMetafieldRequest' => [GetBrandMetafieldRequest::class, 'v3', ['brandId' => 35, 'metafieldId' => 42], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/brands/35/metafields/42', [], null],
            'UpdateBrandMetafieldRequest' => [UpdateBrandMetafieldRequest::class, 'v3', ['brandId' => 35, 'metafieldId' => 42, 'value' => 'B2'], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/brands/35/metafields/42', [], ['value' => 'B2']],
            'DeleteBrandMetafieldRequest' => [DeleteBrandMetafieldRequest::class, 'v3', ['brandId' => 35, 'metafieldId' => 42], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/brands/35/metafields/42', [], null],
            'GetBrandsMetafieldsRequest' => [GetBrandsMetafieldsRequest::class, 'v3', ['queryParams' => ['namespace' => 'Warehouse']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/brands/metafields', ['namespace' => 'Warehouse'], null],
            'CreateBrandsMetafieldsRequest' => [CreateBrandsMetafieldsRequest::class, 'v3', ['data' => [['resource_id' => 35, 'namespace' => 'Warehouse', 'key' => 'Location', 'value' => 'A1', 'permission_set' => 'write']]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/brands/metafields', [], [['resource_id' => 35, 'namespace' => 'Warehouse', 'key' => 'Location', 'value' => 'A1', 'permission_set' => 'write']]],
            'UpdateBrandsMetafieldsRequest' => [UpdateBrandsMetafieldsRequest::class, 'v3', ['data' => [['id' => 42, 'value' => 'B2']]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/brands/metafields', [], [['id' => 42, 'value' => 'B2']]],
            'DeleteBrandsMetafieldsRequest' => [DeleteBrandsMetafieldsRequest::class, 'v3', ['ids' => [42, 43]], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/brands/metafields', [], [42, 43]],
        ];
    }

    private function connector(string $name): Connector
    {
        return match ($name) {
            'v3' => new ManagementApiConnector(storeHash: 'abc123', accessToken: 'token'),
        };
    }
}
