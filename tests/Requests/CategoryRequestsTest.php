<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Tests\Requests;

use PHPUnit\Framework\Attributes\DataProvider;
use RobMellett\BigcommerceHttp\Connectors\ManagementApiConnector;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\CreateCategoriesMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\CreateCategoryMetafieldRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\CreateCategoryRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\CreateTreeCategoriesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\DeleteCategoriesMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\DeleteCategoriesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\DeleteCategoryImageRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\DeleteCategoryMetafieldRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\DeleteCategoryRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\DeleteCategoryTreesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\DeleteTreeCategoriesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\GetCategoriesMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\GetCategoriesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\GetCategoryMetafieldRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\GetCategoryMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\GetCategoryProductSortOrderRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\GetCategoryRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\GetCategoryTreeCategoriesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\GetCategoryTreesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\GetTreeCategoriesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\UpdateCategoriesMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\UpdateCategoryMetafieldRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\UpdateCategoryProductSortOrderRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\UpdateCategoryRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\UpdateTreeCategoriesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Categories\UpsertCategoryTreesRequest;
use RobMellett\BigcommerceHttp\Tests\TestCase;
use Saloon\Enums\Method;
use Saloon\Http\Connector;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;
use Saloon\Http\Request;

/**
 * Behavioural tests for the Categories requests: each one is sent through a
 * mocked connector and the method, URL, query string and JSON body that
 * would have reached BigCommerce are asserted.
 */
class CategoryRequestsTest extends TestCase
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
            'GetCategoryTreesRequest' => [GetCategoryTreesRequest::class, 'v3', ['queryParams' => ['channel_id:in' => '1,2']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/trees', ['channel_id:in' => '1,2'], null],
            'UpsertCategoryTreesRequest' => [UpsertCategoryTreesRequest::class, 'v3', ['data' => [['name' => 'Main tree', 'channels' => [1]]]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/trees', [], [['name' => 'Main tree', 'channels' => [1]]]],
            'DeleteCategoryTreesRequest' => [DeleteCategoryTreesRequest::class, 'v3', ['queryParams' => ['id:in' => '2,3']], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/trees', ['id:in' => '2,3'], null],
            'GetCategoryTreeCategoriesRequest' => [GetCategoryTreeCategoriesRequest::class, 'v3', ['treeId' => 1, 'queryParams' => ['depth' => 2]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/trees/1/categories', ['depth' => 2], null],
            'GetTreeCategoriesRequest' => [GetTreeCategoriesRequest::class, 'v3', ['queryParams' => ['tree_id:in' => '1', 'limit' => 250]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/trees/categories', ['tree_id:in' => '1', 'limit' => 250], null],
            'CreateTreeCategoriesRequest' => [CreateTreeCategoriesRequest::class, 'v3', ['data' => [['name' => 'Bath', 'tree_id' => 1, 'parent_id' => 0]]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/trees/categories', [], [['name' => 'Bath', 'tree_id' => 1, 'parent_id' => 0]]],
            'UpdateTreeCategoriesRequest' => [UpdateTreeCategoriesRequest::class, 'v3', ['data' => [['category_id' => 18, 'name' => 'Bath & Body']]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/trees/categories', [], [['category_id' => 18, 'name' => 'Bath & Body']]],
            'DeleteTreeCategoriesRequest' => [DeleteTreeCategoriesRequest::class, 'v3', ['queryParams' => ['category_id:in' => '18,19']], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/trees/categories', ['category_id:in' => '18,19'], null],
            'GetCategoriesRequest' => [GetCategoriesRequest::class, 'v3', ['queryParams' => ['parent_id' => 0, 'is_visible' => true, 'limit' => 250]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/categories', ['parent_id' => 0, 'is_visible' => true, 'limit' => 250], null],
            'CreateCategoryRequest' => [CreateCategoryRequest::class, 'v3', ['payload' => ['name' => 'Bath', 'parent_id' => 0, 'is_visible' => true]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/categories', [], ['name' => 'Bath', 'parent_id' => 0, 'is_visible' => true]],
            'DeleteCategoriesRequest' => [DeleteCategoriesRequest::class, 'v3', ['queryParams' => ['id:in' => '18,19']], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/categories', ['id:in' => '18,19'], null],
            'GetCategoryRequest' => [GetCategoryRequest::class, 'v3', ['categoryId' => 18, 'queryParams' => ['include_fields' => 'name,parent_id']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/categories/18', ['include_fields' => 'name,parent_id'], null],
            'UpdateCategoryRequest' => [UpdateCategoryRequest::class, 'v3', ['categoryId' => 18, 'payload' => ['name' => 'Bath & Body', 'sort_order' => 2]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/categories/18', [], ['name' => 'Bath & Body', 'sort_order' => 2]],
            'DeleteCategoryRequest' => [DeleteCategoryRequest::class, 'v3', ['categoryId' => 18], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/categories/18', [], null],
            'DeleteCategoryImageRequest' => [DeleteCategoryImageRequest::class, 'v3', ['categoryId' => 18], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/categories/18/image', [], null],
            'GetCategoryProductSortOrderRequest' => [GetCategoryProductSortOrderRequest::class, 'v3', ['categoryId' => 18], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/categories/18/products/sort-order', [], null],
            'UpdateCategoryProductSortOrderRequest' => [UpdateCategoryProductSortOrderRequest::class, 'v3', ['categoryId' => 18, 'data' => [['product_id' => 123, 'sort_order' => 1], ['product_id' => 124, 'sort_order' => 2]]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/categories/18/products/sort-order', [], [['product_id' => 123, 'sort_order' => 1], ['product_id' => 124, 'sort_order' => 2]]],
            'GetCategoryMetafieldsRequest' => [GetCategoryMetafieldsRequest::class, 'v3', ['categoryId' => 18, 'queryParams' => ['namespace' => 'Warehouse']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/categories/18/metafields', ['namespace' => 'Warehouse'], null],
            'CreateCategoryMetafieldRequest' => [CreateCategoryMetafieldRequest::class, 'v3', ['categoryId' => 18, 'namespace' => 'Warehouse', 'key' => 'Location', 'value' => 'A1', 'permissionSet' => 'write'], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/categories/18/metafields', [], ['namespace' => 'Warehouse', 'key' => 'Location', 'value' => 'A1', 'permission_set' => 'write']],
            'GetCategoryMetafieldRequest' => [GetCategoryMetafieldRequest::class, 'v3', ['categoryId' => 18, 'metafieldId' => 42], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/categories/18/metafields/42', [], null],
            'UpdateCategoryMetafieldRequest' => [UpdateCategoryMetafieldRequest::class, 'v3', ['categoryId' => 18, 'metafieldId' => 42, 'value' => 'B2'], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/categories/18/metafields/42', [], ['value' => 'B2']],
            'DeleteCategoryMetafieldRequest' => [DeleteCategoryMetafieldRequest::class, 'v3', ['categoryId' => 18, 'metafieldId' => 42], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/categories/18/metafields/42', [], null],
            'GetCategoriesMetafieldsRequest' => [GetCategoriesMetafieldsRequest::class, 'v3', ['queryParams' => ['namespace' => 'Warehouse']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/categories/metafields', ['namespace' => 'Warehouse'], null],
            'CreateCategoriesMetafieldsRequest' => [CreateCategoriesMetafieldsRequest::class, 'v3', ['data' => [['resource_id' => 18, 'namespace' => 'Warehouse', 'key' => 'Location', 'value' => 'A1', 'permission_set' => 'write']]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/categories/metafields', [], [['resource_id' => 18, 'namespace' => 'Warehouse', 'key' => 'Location', 'value' => 'A1', 'permission_set' => 'write']]],
            'UpdateCategoriesMetafieldsRequest' => [UpdateCategoriesMetafieldsRequest::class, 'v3', ['data' => [['id' => 42, 'value' => 'B2']]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/categories/metafields', [], [['id' => 42, 'value' => 'B2']]],
            'DeleteCategoriesMetafieldsRequest' => [DeleteCategoriesMetafieldsRequest::class, 'v3', ['ids' => [42, 43]], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/catalog/categories/metafields', [], [42, 43]],
        ];
    }

    private function connector(string $name): Connector
    {
        return match ($name) {
            'v3' => new ManagementApiConnector(storeHash: 'abc123', accessToken: 'token'),
        };
    }
}
