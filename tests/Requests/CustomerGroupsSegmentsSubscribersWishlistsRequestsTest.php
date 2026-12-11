<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Tests\Requests;

use PHPUnit\Framework\Attributes\DataProvider;
use RobMellett\BigcommerceHttp\Connectors\ManagementApiConnector;
use RobMellett\BigcommerceHttp\Connectors\ManagementApiV2Connector;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Customers\CreateCustomerGroupRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Customers\DeleteCustomerGroupRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Customers\GetCustomerGroupRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Customers\GetCustomerGroupsCountRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Customers\GetCustomerGroupsRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Customers\UpdateCustomerGroupRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\AddShopperProfilesToSegmentRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\AddWishlistItemsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\CreateSegmentsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\CreateShopperProfilesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\CreateSubscriberRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\CreateWishlistRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\DeleteSegmentsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\DeleteShopperProfilesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\DeleteSubscriberRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\DeleteSubscribersRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\DeleteWishlistItemRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\DeleteWishlistRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\GetSegmentShopperProfilesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\GetSegmentsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\GetShopperProfileSegmentsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\GetShopperProfilesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\GetSubscriberRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\GetSubscribersRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\GetWishlistRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\GetWishlistsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\RemoveShopperProfilesFromSegmentRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\UpdateSegmentsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\UpdateSubscriberRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\UpdateWishlistRequest;
use RobMellett\BigcommerceHttp\Tests\TestCase;
use Saloon\Enums\Method;
use Saloon\Http\Connector;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;
use Saloon\Http\Request;

/**
 * Behavioural tests for the Customer Groups, Segments, Subscribers and Wishlists requests: each one is sent through a
 * mocked connector and the method, URL, query string and JSON body that
 * would have reached BigCommerce are asserted.
 */
class CustomerGroupsSegmentsSubscribersWishlistsRequestsTest extends TestCase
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
            'GetCustomerGroupsRequest' => [GetCustomerGroupsRequest::class, 'v2', ['queryParams' => ['is_default' => false]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v2/customer_groups', ['is_default' => false], null],
            'CreateCustomerGroupRequest' => [CreateCustomerGroupRequest::class, 'v2', ['payload' => ['name' => 'Wholesale', 'discount_rules' => [['type' => 'all', 'method' => 'percent', 'amount' => '10.0000']]]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v2/customer_groups', [], ['name' => 'Wholesale', 'discount_rules' => [['type' => 'all', 'method' => 'percent', 'amount' => '10.0000']]]],
            'GetCustomerGroupsCountRequest' => [GetCustomerGroupsCountRequest::class, 'v2', [], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v2/customer_groups/count', [], null],
            'GetCustomerGroupRequest' => [GetCustomerGroupRequest::class, 'v2', ['groupId' => 2], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v2/customer_groups/2', [], null],
            'UpdateCustomerGroupRequest' => [UpdateCustomerGroupRequest::class, 'v2', ['groupId' => 2, 'payload' => ['name' => 'Wholesale (AU)']], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v2/customer_groups/2', [], ['name' => 'Wholesale (AU)']],
            'DeleteCustomerGroupRequest' => [DeleteCustomerGroupRequest::class, 'v2', ['groupId' => 2], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v2/customer_groups/2', [], null],
            'GetSegmentsRequest' => [GetSegmentsRequest::class, 'v3', ['queryParams' => ['id:in' => '1f4a2b7c-5d6e-4f80-9a1b-2c3d4e5f6a7b']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/segments', ['id:in' => '1f4a2b7c-5d6e-4f80-9a1b-2c3d4e5f6a7b'], null],
            'CreateSegmentsRequest' => [CreateSegmentsRequest::class, 'v3', ['data' => [['name' => 'VIP', 'description' => 'Top spenders']]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/segments', [], [['name' => 'VIP', 'description' => 'Top spenders']]],
            'UpdateSegmentsRequest' => [UpdateSegmentsRequest::class, 'v3', ['data' => [['id' => '1f4a2b7c-5d6e-4f80-9a1b-2c3d4e5f6a7b', 'name' => 'VIP (AU)']]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/segments', [], [['id' => '1f4a2b7c-5d6e-4f80-9a1b-2c3d4e5f6a7b', 'name' => 'VIP (AU)']]],
            'DeleteSegmentsRequest' => [DeleteSegmentsRequest::class, 'v3', ['queryParams' => ['id:in' => '1f4a2b7c-5d6e-4f80-9a1b-2c3d4e5f6a7b']], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/segments', ['id:in' => '1f4a2b7c-5d6e-4f80-9a1b-2c3d4e5f6a7b'], null],
            'GetSegmentShopperProfilesRequest' => [GetSegmentShopperProfilesRequest::class, 'v3', ['segmentId' => '1f4a2b7c-5d6e-4f80-9a1b-2c3d4e5f6a7b', 'queryParams' => ['limit' => 50]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/segments/1f4a2b7c-5d6e-4f80-9a1b-2c3d4e5f6a7b/shopper-profiles', ['limit' => 50], null],
            'AddShopperProfilesToSegmentRequest' => [AddShopperProfilesToSegmentRequest::class, 'v3', ['segmentId' => '1f4a2b7c-5d6e-4f80-9a1b-2c3d4e5f6a7b', 'ids' => ['7a6b5c4d-3e2f-4a1b-8c9d-0e1f2a3b4c5d']], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/segments/1f4a2b7c-5d6e-4f80-9a1b-2c3d4e5f6a7b/shopper-profiles', [], ['7a6b5c4d-3e2f-4a1b-8c9d-0e1f2a3b4c5d']],
            'RemoveShopperProfilesFromSegmentRequest' => [RemoveShopperProfilesFromSegmentRequest::class, 'v3', ['segmentId' => '1f4a2b7c-5d6e-4f80-9a1b-2c3d4e5f6a7b', 'queryParams' => ['id:in' => '7a6b5c4d-3e2f-4a1b-8c9d-0e1f2a3b4c5d']], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/segments/1f4a2b7c-5d6e-4f80-9a1b-2c3d4e5f6a7b/shopper-profiles', ['id:in' => '7a6b5c4d-3e2f-4a1b-8c9d-0e1f2a3b4c5d'], null],
            'GetShopperProfilesRequest' => [GetShopperProfilesRequest::class, 'v3', ['queryParams' => ['limit' => 50]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/shopper-profiles', ['limit' => 50], null],
            'CreateShopperProfilesRequest' => [CreateShopperProfilesRequest::class, 'v3', ['data' => [['customer_id' => 11]]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/shopper-profiles', [], [['customer_id' => 11]]],
            'DeleteShopperProfilesRequest' => [DeleteShopperProfilesRequest::class, 'v3', ['queryParams' => ['id:in' => '7a6b5c4d-3e2f-4a1b-8c9d-0e1f2a3b4c5d']], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/shopper-profiles', ['id:in' => '7a6b5c4d-3e2f-4a1b-8c9d-0e1f2a3b4c5d'], null],
            'GetShopperProfileSegmentsRequest' => [GetShopperProfileSegmentsRequest::class, 'v3', ['shopperProfileId' => '7a6b5c4d-3e2f-4a1b-8c9d-0e1f2a3b4c5d', 'queryParams' => ['limit' => 50]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/shopper-profiles/7a6b5c4d-3e2f-4a1b-8c9d-0e1f2a3b4c5d/segments', ['limit' => 50], null],
            'GetSubscribersRequest' => [GetSubscribersRequest::class, 'v3', ['queryParams' => ['email' => 'jane@example.com']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/customers/subscribers', ['email' => 'jane@example.com'], null],
            'CreateSubscriberRequest' => [CreateSubscriberRequest::class, 'v3', ['payload' => ['email' => 'jane@example.com', 'first_name' => 'Jane', 'source' => 'storefront', 'channel_id' => 1]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/customers/subscribers', [], ['email' => 'jane@example.com', 'first_name' => 'Jane', 'source' => 'storefront', 'channel_id' => 1]],
            'DeleteSubscribersRequest' => [DeleteSubscribersRequest::class, 'v3', ['queryParams' => ['email' => 'jane@example.com']], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/customers/subscribers', ['email' => 'jane@example.com'], null],
            'GetSubscriberRequest' => [GetSubscriberRequest::class, 'v3', ['subscriberId' => 61], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/customers/subscribers/61', [], null],
            'UpdateSubscriberRequest' => [UpdateSubscriberRequest::class, 'v3', ['subscriberId' => 61, 'payload' => ['first_name' => 'Janet']], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/customers/subscribers/61', [], ['first_name' => 'Janet']],
            'DeleteSubscriberRequest' => [DeleteSubscriberRequest::class, 'v3', ['subscriberId' => 61], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/customers/subscribers/61', [], null],
            'GetWishlistsRequest' => [GetWishlistsRequest::class, 'v3', ['queryParams' => ['customer_id' => 11]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/wishlists', ['customer_id' => 11], null],
            'CreateWishlistRequest' => [CreateWishlistRequest::class, 'v3', ['payload' => ['customer_id' => 11, 'name' => 'Birthday', 'is_public' => false, 'items' => [['product_id' => 123, 'variant_id' => 456]]]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/wishlists', [], ['customer_id' => 11, 'name' => 'Birthday', 'is_public' => false, 'items' => [['product_id' => 123, 'variant_id' => 456]]]],
            'GetWishlistRequest' => [GetWishlistRequest::class, 'v3', ['wishlistId' => 30], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/wishlists/30', [], null],
            'UpdateWishlistRequest' => [UpdateWishlistRequest::class, 'v3', ['wishlistId' => 30, 'payload' => ['name' => 'Christmas', 'is_public' => true]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/wishlists/30', [], ['name' => 'Christmas', 'is_public' => true]],
            'DeleteWishlistRequest' => [DeleteWishlistRequest::class, 'v3', ['wishlistId' => 30], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/wishlists/30', [], null],
            'AddWishlistItemsRequest' => [AddWishlistItemsRequest::class, 'v3', ['wishlistId' => 30, 'payload' => ['items' => [['product_id' => 124]]]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/wishlists/30/items', [], ['items' => [['product_id' => 124]]]],
            'DeleteWishlistItemRequest' => [DeleteWishlistItemRequest::class, 'v3', ['wishlistId' => 30, 'itemId' => 7], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/wishlists/30/items/7', [], null],
        ];
    }

    private function connector(string $name): Connector
    {
        return match ($name) {
            'v2' => new ManagementApiV2Connector(storeHash: 'abc123', accessToken: 'token'),
            'v3' => new ManagementApiConnector(storeHash: 'abc123', accessToken: 'token'),
        };
    }
}
