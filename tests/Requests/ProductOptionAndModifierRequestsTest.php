<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Tests\Requests;

use PHPUnit\Framework\Attributes\DataProvider;
use RobMellett\BigcommerceHttp\Connectors\ManagementApiConnector;
use RobMellett\BigcommerceHttp\Requests\Management\Products\CreateProductModifierRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\CreateProductModifierValueRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\CreateProductOptionRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\CreateProductOptionValueRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\DeleteProductModifierRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\DeleteProductModifierValueRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\DeleteProductOptionRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\DeleteProductOptionValueRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductModifierRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductModifiersRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductModifierValueRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductModifierValuesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductOptionRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductOptionsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductOptionValueRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\GetProductOptionValuesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\UpdateProductModifierRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\UpdateProductModifierValueRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\UpdateProductOptionRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Products\UpdateProductOptionValueRequest;
use RobMellett\BigcommerceHttp\Tests\TestCase;
use Saloon\Enums\Method;
use Saloon\Http\Connector;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;
use Saloon\Http\Request;

/**
 * Behavioural tests for the Product Options and Modifiers requests: each one is sent through a
 * mocked connector and the method, URL, query string and JSON body that
 * would have reached BigCommerce are asserted.
 */
class ProductOptionAndModifierRequestsTest extends TestCase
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
            'GetProductOptionsRequest' => [GetProductOptionsRequest::class, 'v3', ['productId' => 123, 'queryParams' => ['limit' => 50]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/products/123/options', ['limit' => 50], null],
            'CreateProductOptionRequest' => [CreateProductOptionRequest::class, 'v3', ['productId' => 123, 'payload' => ['display_name' => 'Size', 'type' => 'rectangles', 'option_values' => [['label' => 'Small', 'sort_order' => 0], ['label' => 'Large', 'sort_order' => 1]]]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/products/123/options', [], ['display_name' => 'Size', 'type' => 'rectangles', 'option_values' => [['label' => 'Small', 'sort_order' => 0], ['label' => 'Large', 'sort_order' => 1]]]],
            'GetProductOptionRequest' => [GetProductOptionRequest::class, 'v3', ['productId' => 123, 'optionId' => 151], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/products/123/options/151', [], null],
            'UpdateProductOptionRequest' => [UpdateProductOptionRequest::class, 'v3', ['productId' => 123, 'optionId' => 151, 'payload' => ['display_name' => 'Pack size']], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/products/123/options/151', [], ['display_name' => 'Pack size']],
            'DeleteProductOptionRequest' => [DeleteProductOptionRequest::class, 'v3', ['productId' => 123, 'optionId' => 151], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/products/123/options/151', [], null],
            'GetProductOptionValuesRequest' => [GetProductOptionValuesRequest::class, 'v3', ['productId' => 123, 'optionId' => 151, 'queryParams' => ['limit' => 50]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/products/123/options/151/values', ['limit' => 50], null],
            'CreateProductOptionValueRequest' => [CreateProductOptionValueRequest::class, 'v3', ['productId' => 123, 'optionId' => 151, 'payload' => ['label' => 'Medium', 'sort_order' => 1]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/products/123/options/151/values', [], ['label' => 'Medium', 'sort_order' => 1]],
            'GetProductOptionValueRequest' => [GetProductOptionValueRequest::class, 'v3', ['productId' => 123, 'optionId' => 151, 'valueId' => 190], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/products/123/options/151/values/190', [], null],
            'UpdateProductOptionValueRequest' => [UpdateProductOptionValueRequest::class, 'v3', ['productId' => 123, 'optionId' => 151, 'valueId' => 190, 'payload' => ['label' => 'Medium (M)']], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/products/123/options/151/values/190', [], ['label' => 'Medium (M)']],
            'DeleteProductOptionValueRequest' => [DeleteProductOptionValueRequest::class, 'v3', ['productId' => 123, 'optionId' => 151, 'valueId' => 190], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/products/123/options/151/values/190', [], null],
            'GetProductModifiersRequest' => [GetProductModifiersRequest::class, 'v3', ['productId' => 123, 'queryParams' => ['limit' => 50]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/products/123/modifiers', ['limit' => 50], null],
            'CreateProductModifierRequest' => [CreateProductModifierRequest::class, 'v3', ['productId' => 123, 'payload' => ['display_name' => 'Gift message', 'type' => 'text', 'required' => false]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/products/123/modifiers', [], ['display_name' => 'Gift message', 'type' => 'text', 'required' => false]],
            'GetProductModifierRequest' => [GetProductModifierRequest::class, 'v3', ['productId' => 123, 'modifierId' => 206], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/products/123/modifiers/206', [], null],
            'UpdateProductModifierRequest' => [UpdateProductModifierRequest::class, 'v3', ['productId' => 123, 'modifierId' => 206, 'payload' => ['required' => true]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/products/123/modifiers/206', [], ['required' => true]],
            'DeleteProductModifierRequest' => [DeleteProductModifierRequest::class, 'v3', ['productId' => 123, 'modifierId' => 206], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/products/123/modifiers/206', [], null],
            'GetProductModifierValuesRequest' => [GetProductModifierValuesRequest::class, 'v3', ['productId' => 123, 'modifierId' => 206, 'queryParams' => ['limit' => 50]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/products/123/modifiers/206/values', ['limit' => 50], null],
            'CreateProductModifierValueRequest' => [CreateProductModifierValueRequest::class, 'v3', ['productId' => 123, 'modifierId' => 206, 'payload' => ['label' => 'Gift wrap', 'sort_order' => 0, 'adjusters' => ['price' => ['adjuster' => 'relative', 'adjuster_value' => 5]]]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/products/123/modifiers/206/values', [], ['label' => 'Gift wrap', 'sort_order' => 0, 'adjusters' => ['price' => ['adjuster' => 'relative', 'adjuster_value' => 5]]]],
            'GetProductModifierValueRequest' => [GetProductModifierValueRequest::class, 'v3', ['productId' => 123, 'modifierId' => 206, 'valueId' => 190], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/products/123/modifiers/206/values/190', [], null],
            'UpdateProductModifierValueRequest' => [UpdateProductModifierValueRequest::class, 'v3', ['productId' => 123, 'modifierId' => 206, 'valueId' => 190, 'payload' => ['label' => 'Premium gift wrap']], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/products/123/modifiers/206/values/190', [], ['label' => 'Premium gift wrap']],
            'DeleteProductModifierValueRequest' => [DeleteProductModifierValueRequest::class, 'v3', ['productId' => 123, 'modifierId' => 206, 'valueId' => 190], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/products/123/modifiers/206/values/190', [], null],
        ];
    }

    private function connector(string $name): Connector
    {
        return match ($name) {
            'v3' => new ManagementApiConnector(storeHash: 'abc123', accessToken: 'token'),
        };
    }
}
