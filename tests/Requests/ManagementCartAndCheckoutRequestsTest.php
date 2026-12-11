<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Tests\Requests;

use PHPUnit\Framework\Attributes\DataProvider;
use RobMellett\BigcommerceHttp\Connectors\ManagementApiConnector;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\AddManagementCartLineItemsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\CreateCartMetafieldRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\CreateCartRedirectUrlsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\CreateCartsMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\CreateManagementCartRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\DeleteCartMetafieldRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\DeleteCartsMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\DeleteManagementCartLineItemRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\DeleteManagementCartRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\GetCartMetafieldRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\GetCartMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\GetCartSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\GetCartsMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\GetChannelCartSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\GetManagementCartRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\UpdateCartMetafieldRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\UpdateCartSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\UpdateCartsMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\UpdateChannelCartSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\UpdateManagementCartCustomerRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Carts\UpdateManagementCartLineItemRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\AddCheckoutFeesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\AddManagementCheckoutBillingAddressRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\AddManagementCheckoutCouponRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\AddManagementCheckoutDiscountRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\CreateCheckoutTokenRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\CreateManagementCheckoutConsignmentsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\CreateOrderFromCheckoutRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\DeleteManagementCheckoutConsignmentRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\DeleteManagementCheckoutCouponRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\GetChannelCheckoutSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\GetCheckoutSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\GetManagementCheckoutRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\UpdateChannelCheckoutSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\UpdateCheckoutFeesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\UpdateCheckoutSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\UpdateManagementCheckoutBillingAddressRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\UpdateManagementCheckoutConsignmentRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Checkouts\UpdateManagementCheckoutRequest;
use RobMellett\BigcommerceHttp\Tests\TestCase;
use Saloon\Enums\Method;
use Saloon\Http\Connector;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;
use Saloon\Http\Request;

/**
 * Behavioural tests for the Carts and Checkouts (Management API) requests: each one is sent through a
 * mocked connector and the method, URL, query string and JSON body that
 * would have reached BigCommerce are asserted.
 */
class ManagementCartAndCheckoutRequestsTest extends TestCase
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
            'CreateManagementCartRequest' => [CreateManagementCartRequest::class, 'v3', ['payload' => ['customer_id' => 11, 'channel_id' => 1, 'line_items' => [['product_id' => 123, 'variant_id' => 456, 'quantity' => 1]]], 'queryParams' => ['include' => 'redirect_urls']], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/carts', ['include' => 'redirect_urls'], ['customer_id' => 11, 'channel_id' => 1, 'line_items' => [['product_id' => 123, 'variant_id' => 456, 'quantity' => 1]]]],
            'GetManagementCartRequest' => [GetManagementCartRequest::class, 'v3', ['cartId' => 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', 'queryParams' => ['include' => 'line_items.physical_items.options']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/carts/bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', ['include' => 'line_items.physical_items.options'], null],
            'UpdateManagementCartCustomerRequest' => [UpdateManagementCartCustomerRequest::class, 'v3', ['cartId' => 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', 'payload' => ['customer_id' => 12]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/carts/bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', [], ['customer_id' => 12]],
            'DeleteManagementCartRequest' => [DeleteManagementCartRequest::class, 'v3', ['cartId' => 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b'], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/carts/bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', [], null],
            'AddManagementCartLineItemsRequest' => [AddManagementCartLineItemsRequest::class, 'v3', ['cartId' => 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', 'payload' => ['line_items' => [['product_id' => 124, 'quantity' => 2]]], 'queryParams' => ['include' => 'redirect_urls']], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/carts/bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b/items', ['include' => 'redirect_urls'], ['line_items' => [['product_id' => 124, 'quantity' => 2]]]],
            'UpdateManagementCartLineItemRequest' => [UpdateManagementCartLineItemRequest::class, 'v3', ['cartId' => 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', 'itemId' => '7', 'payload' => ['line_item' => ['product_id' => 124, 'quantity' => 3]], 'queryParams' => ['include' => 'redirect_urls']], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/carts/bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b/items/7', ['include' => 'redirect_urls'], ['line_item' => ['product_id' => 124, 'quantity' => 3]]],
            'DeleteManagementCartLineItemRequest' => [DeleteManagementCartLineItemRequest::class, 'v3', ['cartId' => 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', 'itemId' => '7', 'queryParams' => ['include' => 'redirect_urls']], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/carts/bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b/items/7', ['include' => 'redirect_urls'], null],
            'CreateCartRedirectUrlsRequest' => [CreateCartRedirectUrlsRequest::class, 'v3', ['cartId' => 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', 'payload' => ['query_params' => ['utm_source' => 'app']]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/carts/bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b/redirect_urls', [], ['query_params' => ['utm_source' => 'app']]],
            'GetCartSettingsRequest' => [GetCartSettingsRequest::class, 'v3', [], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/carts/settings', [], null],
            'UpdateCartSettingsRequest' => [UpdateCartSettingsRequest::class, 'v3', ['payload' => ['allow_purchasing' => true]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/carts/settings', [], ['allow_purchasing' => true]],
            'GetChannelCartSettingsRequest' => [GetChannelCartSettingsRequest::class, 'v3', ['channelId' => 1], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/carts/settings/channels/1', [], null],
            'UpdateChannelCartSettingsRequest' => [UpdateChannelCartSettingsRequest::class, 'v3', ['channelId' => 1, 'payload' => ['allow_purchasing' => false]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/carts/settings/channels/1', [], ['allow_purchasing' => false]],
            'GetCartMetafieldsRequest' => [GetCartMetafieldsRequest::class, 'v3', ['cartId' => 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', 'queryParams' => ['namespace' => 'App']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/carts/bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b/metafields', ['namespace' => 'App'], null],
            'CreateCartMetafieldRequest' => [CreateCartMetafieldRequest::class, 'v3', ['cartId' => 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', 'namespace' => 'Warehouse', 'key' => 'Location', 'value' => 'A1', 'permissionSet' => 'write'], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/carts/bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b/metafields', [], ['namespace' => 'Warehouse', 'key' => 'Location', 'value' => 'A1', 'permission_set' => 'write']],
            'GetCartMetafieldRequest' => [GetCartMetafieldRequest::class, 'v3', ['cartId' => 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', 'metafieldId' => 42], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/carts/bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b/metafields/42', [], null],
            'UpdateCartMetafieldRequest' => [UpdateCartMetafieldRequest::class, 'v3', ['cartId' => 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', 'metafieldId' => 42, 'value' => 'B2'], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/carts/bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b/metafields/42', [], ['value' => 'B2']],
            'DeleteCartMetafieldRequest' => [DeleteCartMetafieldRequest::class, 'v3', ['cartId' => 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', 'metafieldId' => 42], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/carts/bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b/metafields/42', [], null],
            'GetCartsMetafieldsRequest' => [GetCartsMetafieldsRequest::class, 'v3', ['queryParams' => ['namespace' => 'App']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/carts/metafields', ['namespace' => 'App'], null],
            'CreateCartsMetafieldsRequest' => [CreateCartsMetafieldsRequest::class, 'v3', ['data' => [['resource_id' => 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', 'namespace' => 'App', 'key' => 'gift', 'value' => 'yes', 'permission_set' => 'write']]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/carts/metafields', [], [['resource_id' => 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', 'namespace' => 'App', 'key' => 'gift', 'value' => 'yes', 'permission_set' => 'write']]],
            'UpdateCartsMetafieldsRequest' => [UpdateCartsMetafieldsRequest::class, 'v3', ['data' => [['id' => 42, 'value' => 'no']]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/carts/metafields', [], [['id' => 42, 'value' => 'no']]],
            'DeleteCartsMetafieldsRequest' => [DeleteCartsMetafieldsRequest::class, 'v3', ['ids' => [42, 43]], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/carts/metafields', [], [42, 43]],
            'GetManagementCheckoutRequest' => [GetManagementCheckoutRequest::class, 'v3', ['checkoutId' => 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', 'queryParams' => ['include' => 'consignments.available_shipping_options']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/checkouts/bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', ['include' => 'consignments.available_shipping_options'], null],
            'UpdateManagementCheckoutRequest' => [UpdateManagementCheckoutRequest::class, 'v3', ['checkoutId' => 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', 'payload' => ['customer_message' => 'Please leave at the door']], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/checkouts/bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', [], ['customer_message' => 'Please leave at the door']],
            'AddManagementCheckoutBillingAddressRequest' => [AddManagementCheckoutBillingAddressRequest::class, 'v3', ['checkoutId' => 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', 'payload' => ['first_name' => 'Jane', 'last_name' => 'Doe', 'email' => 'jane@example.com', 'address1' => '1 Example St', 'city' => 'Melbourne', 'country_code' => 'AU', 'postal_code' => '3000']], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/checkouts/bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b/billing-address', [], ['first_name' => 'Jane', 'last_name' => 'Doe', 'email' => 'jane@example.com', 'address1' => '1 Example St', 'city' => 'Melbourne', 'country_code' => 'AU', 'postal_code' => '3000']],
            'UpdateManagementCheckoutBillingAddressRequest' => [UpdateManagementCheckoutBillingAddressRequest::class, 'v3', ['checkoutId' => 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', 'addressId' => '4', 'payload' => ['postal_code' => '3001']], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/checkouts/bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b/billing-address/4', [], ['postal_code' => '3001']],
            'CreateManagementCheckoutConsignmentsRequest' => [CreateManagementCheckoutConsignmentsRequest::class, 'v3', ['checkoutId' => 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', 'data' => [['address' => ['country_code' => 'AU', 'postal_code' => '3000'], 'line_items' => [['item_id' => 'a1b2c3', 'quantity' => 1]]]], 'queryParams' => ['include' => 'consignments.available_shipping_options']], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/checkouts/bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b/consignments', ['include' => 'consignments.available_shipping_options'], [['address' => ['country_code' => 'AU', 'postal_code' => '3000'], 'line_items' => [['item_id' => 'a1b2c3', 'quantity' => 1]]]]],
            'UpdateManagementCheckoutConsignmentRequest' => [UpdateManagementCheckoutConsignmentRequest::class, 'v3', ['checkoutId' => 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', 'consignmentId' => '8', 'payload' => ['shipping_option_id' => 'abc123'], 'queryParams' => ['include' => 'consignments.available_shipping_options']], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/checkouts/bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b/consignments/8', ['include' => 'consignments.available_shipping_options'], ['shipping_option_id' => 'abc123']],
            'DeleteManagementCheckoutConsignmentRequest' => [DeleteManagementCheckoutConsignmentRequest::class, 'v3', ['checkoutId' => 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', 'consignmentId' => '8'], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/checkouts/bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b/consignments/8', [], null],
            'AddManagementCheckoutCouponRequest' => [AddManagementCheckoutCouponRequest::class, 'v3', ['checkoutId' => 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', 'payload' => ['coupon_code' => 'SAVE10']], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/checkouts/bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b/coupons', [], ['coupon_code' => 'SAVE10']],
            'DeleteManagementCheckoutCouponRequest' => [DeleteManagementCheckoutCouponRequest::class, 'v3', ['checkoutId' => 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', 'couponCode' => 'SAVE10'], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/checkouts/bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b/coupons/SAVE10', [], null],
            'AddManagementCheckoutDiscountRequest' => [AddManagementCheckoutDiscountRequest::class, 'v3', ['checkoutId' => 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', 'payload' => ['cart' => ['discounts' => [['discounted_amount' => 5, 'name' => 'Loyalty']]]]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/checkouts/bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b/discounts', [], ['cart' => ['discounts' => [['discounted_amount' => 5, 'name' => 'Loyalty']]]]],
            'AddCheckoutFeesRequest' => [AddCheckoutFeesRequest::class, 'v3', ['checkoutId' => 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', 'payload' => ['fees' => [['type' => 'custom_fee', 'name' => 'Handling', 'display_name' => 'Handling', 'cost' => 2.5, 'source' => 'app']]]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/checkouts/bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b/fees', [], ['fees' => [['type' => 'custom_fee', 'name' => 'Handling', 'display_name' => 'Handling', 'cost' => 2.5, 'source' => 'app']]]],
            'UpdateCheckoutFeesRequest' => [UpdateCheckoutFeesRequest::class, 'v3', ['checkoutId' => 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', 'payload' => ['fees' => [['id' => 'f1', 'cost' => 3]]]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/checkouts/bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b/fees', [], ['fees' => [['id' => 'f1', 'cost' => 3]]]],
            'CreateOrderFromCheckoutRequest' => [CreateOrderFromCheckoutRequest::class, 'v3', ['checkoutId' => 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b'], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/checkouts/bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b/orders', [], null],
            'CreateCheckoutTokenRequest' => [CreateCheckoutTokenRequest::class, 'v3', ['checkoutId' => 'bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b', 'payload' => ['maxUses' => 1, 'ttl' => 600]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/checkouts/bb1b6bdb-0e46-4fbf-9b48-1c3b4bfdc89b/token', [], ['maxUses' => 1, 'ttl' => 600]],
            'GetCheckoutSettingsRequest' => [GetCheckoutSettingsRequest::class, 'v3', [], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/checkouts/settings', [], null],
            'UpdateCheckoutSettingsRequest' => [UpdateCheckoutSettingsRequest::class, 'v3', ['payload' => ['custom_checkout_script_url' => 'https://example.com/checkout.js']], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/checkouts/settings', [], ['custom_checkout_script_url' => 'https://example.com/checkout.js']],
            'GetChannelCheckoutSettingsRequest' => [GetChannelCheckoutSettingsRequest::class, 'v3', ['channelId' => 1], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/checkouts/settings/channels/1', [], null],
            'UpdateChannelCheckoutSettingsRequest' => [UpdateChannelCheckoutSettingsRequest::class, 'v3', ['channelId' => 1, 'payload' => ['custom_checkout_script_url' => 'https://example.com/checkout.js']], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/checkouts/settings/channels/1', [], ['custom_checkout_script_url' => 'https://example.com/checkout.js']],
        ];
    }

    private function connector(string $name): Connector
    {
        return match ($name) {
            'v3' => new ManagementApiConnector(storeHash: 'abc123', accessToken: 'token'),
        };
    }
}
