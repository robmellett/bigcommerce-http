<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Tests\Requests;

use PHPUnit\Framework\Attributes\DataProvider;
use RobMellett\BigcommerceHttp\Connectors\ManagementApiConnector;
use RobMellett\BigcommerceHttp\Requests\Management\Products\CreateProductVariantImageRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\CreateProductVariantRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\DeleteProductVariantRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductVariantRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductVariantsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetVariantsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\UpdateProductVariantRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\UpdateVariantsRequest;
use RobMellett\BigcommerceHttp\Tests\TestCase;
use Saloon\Enums\Method;
use Saloon\Http\Connector;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;
use Saloon\Http\Request;

/**
 * Behavioural tests for the Product Variants requests: each one is sent through a
 * mocked connector and the method, URL, query string and JSON body that
 * would have reached BigCommerce are asserted.
 */
class ProductVariantRequestsTest extends TestCase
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
            'GetProductVariantsRequest' => [GetProductVariantsRequest::class, 'v3', ['productId' => 123, 'queryParams' => ['include_fields' => 'sku,price,inventory_level', 'limit' => 250]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/products/123/variants', ['include_fields' => 'sku,price,inventory_level', 'limit' => 250], null],
            'CreateProductVariantRequest' => [CreateProductVariantRequest::class, 'v3', ['productId' => 123, 'payload' => ['sku' => 'SM-13-RED', 'price' => 19.95, 'option_values' => [['option_id' => 151, 'id' => 190]]]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/products/123/variants', [], ['sku' => 'SM-13-RED', 'price' => 19.95, 'option_values' => [['option_id' => 151, 'id' => 190]]]],
            'GetProductVariantRequest' => [GetProductVariantRequest::class, 'v3', ['productId' => 123, 'variantId' => 456, 'queryParams' => ['include_fields' => 'sku,inventory_level']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/products/123/variants/456', ['include_fields' => 'sku,inventory_level'], null],
            'UpdateProductVariantRequest' => [UpdateProductVariantRequest::class, 'v3', ['productId' => 123, 'variantId' => 456, 'payload' => ['price' => 24.95, 'inventory_level' => 10]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/products/123/variants/456', [], ['price' => 24.95, 'inventory_level' => 10]],
            'DeleteProductVariantRequest' => [DeleteProductVariantRequest::class, 'v3', ['productId' => 123, 'variantId' => 456], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/products/123/variants/456', [], null],
            'CreateProductVariantImageRequest' => [CreateProductVariantImageRequest::class, 'v3', ['productId' => 123, 'variantId' => 456, 'payload' => ['image_url' => 'https://example.com/images/sm-13-red.jpg']], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/products/123/variants/456/image', [], ['image_url' => 'https://example.com/images/sm-13-red.jpg']],
            'GetVariantsRequest' => [GetVariantsRequest::class, 'v3', ['queryParams' => ['sku:in' => 'SM-13-RED,SM-13-BLUE', 'limit' => 250]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/variants', ['sku:in' => 'SM-13-RED,SM-13-BLUE', 'limit' => 250], null],
            'UpdateVariantsRequest' => [UpdateVariantsRequest::class, 'v3', ['data' => [['id' => 456, 'price' => 24.95], ['id' => 457, 'inventory_level' => 0]]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/variants', [], [['id' => 456, 'price' => 24.95], ['id' => 457, 'inventory_level' => 0]]],
        ];
    }

    private function connector(string $name): Connector
    {
        return match ($name) {
            'v3' => new ManagementApiConnector(storeHash: 'abc123', accessToken: 'token'),
        };
    }
}
