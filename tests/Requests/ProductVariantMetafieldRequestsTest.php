<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Tests\Requests;

use PHPUnit\Framework\Attributes\DataProvider;
use RobMellett\BigcommerceHttp\Connectors\ManagementApiConnector;
use RobMellett\BigcommerceHttp\Requests\Management\Products\CreateProductVariantMetafieldRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\CreateVariantsMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\DeleteProductVariantMetafieldRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\DeleteVariantsMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductVariantMetafieldRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductVariantMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetVariantsMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\UpdateProductVariantMetafieldRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\UpdateVariantsMetafieldsRequest;
use RobMellett\BigcommerceHttp\Tests\TestCase;
use Saloon\Enums\Method;
use Saloon\Http\Connector;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;
use Saloon\Http\Request;

/**
 * Behavioural tests for the Product Variant Metafields requests: each one is sent through a
 * mocked connector and the method, URL, query string and JSON body that
 * would have reached BigCommerce are asserted.
 */
class ProductVariantMetafieldRequestsTest extends TestCase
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
            'GetProductVariantMetafieldsRequest' => [GetProductVariantMetafieldsRequest::class, 'v3', ['productId' => 123, 'variantId' => 456, 'queryParams' => ['namespace' => 'Warehouse']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/products/123/variants/456/metafields', ['namespace' => 'Warehouse'], null],
            'CreateProductVariantMetafieldRequest' => [CreateProductVariantMetafieldRequest::class, 'v3', ['productId' => 123, 'variantId' => 456, 'namespace' => 'Warehouse', 'key' => 'Location', 'value' => 'A1', 'permissionSet' => 'write'], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/products/123/variants/456/metafields', [], ['namespace' => 'Warehouse', 'key' => 'Location', 'value' => 'A1', 'permission_set' => 'write']],
            'GetProductVariantMetafieldRequest' => [GetProductVariantMetafieldRequest::class, 'v3', ['productId' => 123, 'variantId' => 456, 'metafieldId' => 42], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/products/123/variants/456/metafields/42', [], null],
            'UpdateProductVariantMetafieldRequest' => [UpdateProductVariantMetafieldRequest::class, 'v3', ['productId' => 123, 'variantId' => 456, 'metafieldId' => 42, 'value' => 'B2'], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/products/123/variants/456/metafields/42', [], ['value' => 'B2']],
            'DeleteProductVariantMetafieldRequest' => [DeleteProductVariantMetafieldRequest::class, 'v3', ['productId' => 123, 'variantId' => 456, 'metafieldId' => 42], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/products/123/variants/456/metafields/42', [], null],
            'GetVariantsMetafieldsRequest' => [GetVariantsMetafieldsRequest::class, 'v3', ['queryParams' => ['namespace' => 'Warehouse']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/variants/metafields', ['namespace' => 'Warehouse'], null],
            'CreateVariantsMetafieldsRequest' => [CreateVariantsMetafieldsRequest::class, 'v3', ['data' => [['resource_id' => 456, 'namespace' => 'Warehouse', 'key' => 'Location', 'value' => 'A1', 'permission_set' => 'write']]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/variants/metafields', [], [['resource_id' => 456, 'namespace' => 'Warehouse', 'key' => 'Location', 'value' => 'A1', 'permission_set' => 'write']]],
            'UpdateVariantsMetafieldsRequest' => [UpdateVariantsMetafieldsRequest::class, 'v3', ['data' => [['id' => 42, 'value' => 'B2']]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/variants/metafields', [], [['id' => 42, 'value' => 'B2']]],
            'DeleteVariantsMetafieldsRequest' => [DeleteVariantsMetafieldsRequest::class, 'v3', ['ids' => [42, 43]], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/variants/metafields', [], [42, 43]],
        ];
    }

    private function connector(string $name): Connector
    {
        return match ($name) {
            'v3' => new ManagementApiConnector(storeHash: 'abc123', accessToken: 'token'),
        };
    }
}
