<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Tests\Requests;

use PHPUnit\Framework\Attributes\DataProvider;
use RobMellett\BigcommerceHttp\Connectors\ManagementApiConnector;
use RobMellett\BigcommerceHttp\Connectors\ManagementApiV2Connector;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetAnalyticsProviderRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetAnalyticsProvidersRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetAvailableSearchFiltersRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetCatalogSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetEmailStatusesSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetInventoryNotificationsSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetInventorySettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetLogoSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetSearchFilterContextsSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetSearchFiltersSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetStorefrontCategorySettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetStorefrontProductSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetStorefrontRobotsTxtSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetStorefrontSearchSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetStorefrontSecuritySettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetStorefrontSeoSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetStorefrontStatusSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetStoreLocaleSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetStoreProfileSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\GetUnitsOfMeasurementSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateAnalyticsProviderRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateCatalogSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateEmailStatusesSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateInventoryNotificationsSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateInventorySettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateLogoSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateSearchFilterContextsSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateSearchFiltersSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateStorefrontCategorySettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateStorefrontProductSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateStorefrontRobotsTxtSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateStorefrontSearchSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateStorefrontSecuritySettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateStorefrontSeoSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateStorefrontStatusSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateStoreLocaleSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateStoreProfileSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Settings\UpdateUnitsOfMeasurementSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Shipping\DeleteProductsCustomsInformationRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Shipping\GetChannelShippingSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Shipping\GetProductsCustomsInformationRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Shipping\GetShippingSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Shipping\UpdateChannelShippingSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Shipping\UpdateShippingSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Shipping\UpsertProductsCustomsInformationRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Store\CreateStoreMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Store\DeleteStoreMetafieldRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Store\DeleteStoreMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Store\GetStoreMetafieldRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Store\GetStoreMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Store\UpdateStoreMetafieldRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Store\UpdateStoreMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Tax\CreateTaxRatesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Tax\CreateTaxZonesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Tax\DeleteTaxRatesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Tax\DeleteTaxZonesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Tax\GetTaxRatesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Tax\GetTaxSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Tax\GetTaxZonesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Tax\UpdateTaxRatesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Tax\UpdateTaxSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Tax\UpdateTaxZonesRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Currencies\CreateCurrencyRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Currencies\DeleteCurrencyRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Currencies\GetCurrenciesRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Currencies\GetCurrencyRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Currencies\UpdateCurrencyRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Shipping\CreateShippingCarrierConnectionRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Shipping\CreateShippingMethodRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Shipping\CreateShippingZoneRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Shipping\DeleteShippingCarrierConnectionRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Shipping\DeleteShippingMethodRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Shipping\DeleteShippingZoneRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Shipping\GetShippingMethodRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Shipping\GetShippingMethodsRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Shipping\GetShippingZoneRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Shipping\GetShippingZonesRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Shipping\UpdateShippingCarrierConnectionRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Shipping\UpdateShippingMethodRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Shipping\UpdateShippingZoneRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Store\GetStoreInformationRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Store\GetStoreTimeRequest;
use RobMellett\BigcommerceHttp\Tests\TestCase;
use Saloon\Enums\Method;
use Saloon\Http\Connector;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;
use Saloon\Http\Request;

/**
 * Behavioural tests for the Store Setup requests: each one is sent through a
 * mocked connector and the method, URL, query string and JSON body that
 * would have reached BigCommerce are asserted.
 */
class StoreSetupRequestsTest extends TestCase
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
            'GetStoreInformationRequest' => [GetStoreInformationRequest::class, 'v2', [], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v2/store', [], null],
            'GetStoreTimeRequest' => [GetStoreTimeRequest::class, 'v2', [], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v2/time', [], null],
            'GetStoreMetafieldsRequest' => [GetStoreMetafieldsRequest::class, 'v3', ['queryParams' => ['namespace' => 'Warehouse']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/store/metafields', ['namespace' => 'Warehouse'], null],
            'CreateStoreMetafieldsRequest' => [CreateStoreMetafieldsRequest::class, 'v3', ['data' => [['namespace' => 'Warehouse', 'key' => 'Location', 'value' => 'A1', 'permission_set' => 'write']]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/store/metafields', [], [['namespace' => 'Warehouse', 'key' => 'Location', 'value' => 'A1', 'permission_set' => 'write']]],
            'UpdateStoreMetafieldsRequest' => [UpdateStoreMetafieldsRequest::class, 'v3', ['data' => [['id' => 42, 'value' => 'B2']]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/store/metafields', [], [['id' => 42, 'value' => 'B2']]],
            'DeleteStoreMetafieldsRequest' => [DeleteStoreMetafieldsRequest::class, 'v3', ['ids' => [42, 43]], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/store/metafields', [], [42, 43]],
            'GetStoreMetafieldRequest' => [GetStoreMetafieldRequest::class, 'v3', ['metafieldId' => 42], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/store/metafields/42', [], null],
            'UpdateStoreMetafieldRequest' => [UpdateStoreMetafieldRequest::class, 'v3', ['metafieldId' => 42, 'value' => 'B2'], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/store/metafields/42', [], ['value' => 'B2']],
            'DeleteStoreMetafieldRequest' => [DeleteStoreMetafieldRequest::class, 'v3', ['metafieldId' => 42], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/store/metafields/42', [], null],
            'GetCurrenciesRequest' => [GetCurrenciesRequest::class, 'v2', ['queryParams' => ['limit' => 50]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v2/currencies', ['limit' => 50], null],
            'CreateCurrencyRequest' => [CreateCurrencyRequest::class, 'v2', ['payload' => ['currency_code' => 'NZD', 'country_iso2' => 'NZ', 'currency_exchange_rate' => '1.0900', 'token' => '$', 'enabled' => true]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v2/currencies', [], ['currency_code' => 'NZD', 'country_iso2' => 'NZ', 'currency_exchange_rate' => '1.0900', 'token' => '$', 'enabled' => true]],
            'GetCurrencyRequest' => [GetCurrencyRequest::class, 'v2', ['currencyId' => 2], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v2/currencies/2', [], null],
            'UpdateCurrencyRequest' => [UpdateCurrencyRequest::class, 'v2', ['currencyId' => 2, 'payload' => ['currency_exchange_rate' => '1.1000']], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v2/currencies/2', [], ['currency_exchange_rate' => '1.1000']],
            'DeleteCurrencyRequest' => [DeleteCurrencyRequest::class, 'v2', ['currencyId' => 2], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v2/currencies/2', [], null],
            'GetShippingZonesRequest' => [GetShippingZonesRequest::class, 'v2', [], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v2/shipping/zones', [], null],
            'CreateShippingZoneRequest' => [CreateShippingZoneRequest::class, 'v2', ['payload' => ['name' => 'Australia', 'type' => 'country', 'locations' => [['country_iso2' => 'AU']]]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v2/shipping/zones', [], ['name' => 'Australia', 'type' => 'country', 'locations' => [['country_iso2' => 'AU']]]],
            'GetShippingZoneRequest' => [GetShippingZoneRequest::class, 'v2', ['zoneId' => 3], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v2/shipping/zones/3', [], null],
            'UpdateShippingZoneRequest' => [UpdateShippingZoneRequest::class, 'v2', ['zoneId' => 3, 'payload' => ['name' => 'Australia (mainland)']], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v2/shipping/zones/3', [], ['name' => 'Australia (mainland)']],
            'DeleteShippingZoneRequest' => [DeleteShippingZoneRequest::class, 'v2', ['zoneId' => 3], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v2/shipping/zones/3', [], null],
            'GetShippingMethodsRequest' => [GetShippingMethodsRequest::class, 'v2', ['zoneId' => 3], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v2/shipping/zones/3/methods', [], null],
            'CreateShippingMethodRequest' => [CreateShippingMethodRequest::class, 'v2', ['zoneId' => 3, 'payload' => ['name' => 'Flat rate', 'type' => 'perorder', 'settings' => ['rate' => 9.95], 'enabled' => true]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v2/shipping/zones/3/methods', [], ['name' => 'Flat rate', 'type' => 'perorder', 'settings' => ['rate' => 9.95], 'enabled' => true]],
            'GetShippingMethodRequest' => [GetShippingMethodRequest::class, 'v2', ['zoneId' => 3, 'methodId' => 6], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v2/shipping/zones/3/methods/6', [], null],
            'UpdateShippingMethodRequest' => [UpdateShippingMethodRequest::class, 'v2', ['zoneId' => 3, 'methodId' => 6, 'payload' => ['settings' => ['rate' => 12.95]]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v2/shipping/zones/3/methods/6', [], ['settings' => ['rate' => 12.95]]],
            'DeleteShippingMethodRequest' => [DeleteShippingMethodRequest::class, 'v2', ['zoneId' => 3, 'methodId' => 6], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v2/shipping/zones/3/methods/6', [], null],
            'CreateShippingCarrierConnectionRequest' => [CreateShippingCarrierConnectionRequest::class, 'v2', ['payload' => ['carrier_id' => 'auspost', 'connection' => ['auth_key' => 'xxxx', 'test_mode' => false]]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v2/shipping/carrier/connection', [], ['carrier_id' => 'auspost', 'connection' => ['auth_key' => 'xxxx', 'test_mode' => false]]],
            'UpdateShippingCarrierConnectionRequest' => [UpdateShippingCarrierConnectionRequest::class, 'v2', ['payload' => ['carrier_id' => 'auspost', 'connection' => ['test_mode' => true]]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v2/shipping/carrier/connection', [], ['carrier_id' => 'auspost', 'connection' => ['test_mode' => true]]],
            'DeleteShippingCarrierConnectionRequest' => [DeleteShippingCarrierConnectionRequest::class, 'v2', ['payload' => ['carrier_id' => 'auspost']], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v2/shipping/carrier/connection', [], ['carrier_id' => 'auspost']],
            'GetShippingSettingsRequest' => [GetShippingSettingsRequest::class, 'v3', [], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/shipping/settings', [], null],
            'UpdateShippingSettingsRequest' => [UpdateShippingSettingsRequest::class, 'v3', ['payload' => ['checkout' => ['shipping_quotes' => ['enabled' => true]]]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/shipping/settings', [], ['checkout' => ['shipping_quotes' => ['enabled' => true]]]],
            'GetChannelShippingSettingsRequest' => [GetChannelShippingSettingsRequest::class, 'v3', ['channelId' => 1], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/shipping/settings/channels/1', [], null],
            'UpdateChannelShippingSettingsRequest' => [UpdateChannelShippingSettingsRequest::class, 'v3', ['channelId' => 1, 'payload' => ['checkout' => ['shipping_quotes' => ['enabled' => false]]]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/shipping/settings/channels/1', [], ['checkout' => ['shipping_quotes' => ['enabled' => false]]]],
            'GetProductsCustomsInformationRequest' => [GetProductsCustomsInformationRequest::class, 'v3', ['queryParams' => ['product_id:in' => '123,124']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/shipping/products/customs-information', ['product_id:in' => '123,124'], null],
            'UpsertProductsCustomsInformationRequest' => [UpsertProductsCustomsInformationRequest::class, 'v3', ['data' => [['product_id' => 123, 'country_of_origin' => 'AU', 'commodity_description' => 'Notebook', 'international_shipping' => true, 'hs_codes' => ['ALL' => '4820.10']]]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/shipping/products/customs-information', [], [['product_id' => 123, 'country_of_origin' => 'AU', 'commodity_description' => 'Notebook', 'international_shipping' => true, 'hs_codes' => ['ALL' => '4820.10']]]],
            'DeleteProductsCustomsInformationRequest' => [DeleteProductsCustomsInformationRequest::class, 'v3', ['queryParams' => ['product_id:in' => '123,124']], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/shipping/products/customs-information', ['product_id:in' => '123,124'], null],
            'GetTaxZonesRequest' => [GetTaxZonesRequest::class, 'v3', ['queryParams' => ['limit' => 50]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/tax/zones', ['limit' => 50], null],
            'CreateTaxZonesRequest' => [CreateTaxZonesRequest::class, 'v3', ['data' => [['name' => 'Australia', 'enabled' => true, 'locations' => [['country_code' => 'AU']]]]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/tax/zones', [], [['name' => 'Australia', 'enabled' => true, 'locations' => [['country_code' => 'AU']]]]],
            'UpdateTaxZonesRequest' => [UpdateTaxZonesRequest::class, 'v3', ['data' => [['id' => 3, 'enabled' => false]]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/tax/zones', [], [['id' => 3, 'enabled' => false]]],
            'DeleteTaxZonesRequest' => [DeleteTaxZonesRequest::class, 'v3', ['queryParams' => ['id:in' => '3,4']], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/tax/zones', ['id:in' => '3,4'], null],
            'GetTaxRatesRequest' => [GetTaxRatesRequest::class, 'v3', ['queryParams' => ['tax_zone_id:in' => '3']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/tax/rates', ['tax_zone_id:in' => '3'], null],
            'CreateTaxRatesRequest' => [CreateTaxRatesRequest::class, 'v3', ['data' => [['tax_zone_id' => 3, 'name' => 'GST', 'enabled' => true, 'class_rates' => [['rate' => 10, 'tax_class_id' => 0]]]]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/tax/rates', [], [['tax_zone_id' => 3, 'name' => 'GST', 'enabled' => true, 'class_rates' => [['rate' => 10, 'tax_class_id' => 0]]]]],
            'UpdateTaxRatesRequest' => [UpdateTaxRatesRequest::class, 'v3', ['data' => [['id' => 1, 'name' => 'GST (10%)']]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/tax/rates', [], [['id' => 1, 'name' => 'GST (10%)']]],
            'DeleteTaxRatesRequest' => [DeleteTaxRatesRequest::class, 'v3', ['queryParams' => ['id:in' => '1,2']], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/tax/rates', ['id:in' => '1,2'], null],
            'GetTaxSettingsRequest' => [GetTaxSettingsRequest::class, 'v3', [], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/tax/settings', [], null],
            'UpdateTaxSettingsRequest' => [UpdateTaxSettingsRequest::class, 'v3', ['payload' => ['tax_entered_with_prices' => true]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/tax/settings', [], ['tax_entered_with_prices' => true]],
            'GetAnalyticsProvidersRequest' => [GetAnalyticsProvidersRequest::class, 'v3', ['queryParams' => ['channel_id' => 1]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/settings/analytics', ['channel_id' => 1], null],
            'GetAnalyticsProviderRequest' => [GetAnalyticsProviderRequest::class, 'v3', ['settingId' => 1, 'queryParams' => ['channel_id' => 1]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/settings/analytics/1', ['channel_id' => 1], null],
            'UpdateAnalyticsProviderRequest' => [UpdateAnalyticsProviderRequest::class, 'v3', ['settingId' => 1, 'payload' => ['enabled' => true, 'data_tag_enabled' => true], 'queryParams' => ['channel_id' => 1]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/settings/analytics/1', ['channel_id' => 1], ['enabled' => true, 'data_tag_enabled' => true]],
            'GetCatalogSettingsRequest' => [GetCatalogSettingsRequest::class, 'v3', ['queryParams' => ['channel_id' => 1]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/settings/catalog', ['channel_id' => 1], null],
            'UpdateCatalogSettingsRequest' => [UpdateCatalogSettingsRequest::class, 'v3', ['payload' => ['product_breadcrumbs' => 'show-one'], 'queryParams' => ['channel_id' => 1]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/settings/catalog', ['channel_id' => 1], ['product_breadcrumbs' => 'show-one']],
            'GetEmailStatusesSettingsRequest' => [GetEmailStatusesSettingsRequest::class, 'v3', ['queryParams' => ['channel_id' => 1]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/settings/email-statuses', ['channel_id' => 1], null],
            'UpdateEmailStatusesSettingsRequest' => [UpdateEmailStatusesSettingsRequest::class, 'v3', ['payload' => ['account_details_changed' => true], 'queryParams' => ['channel_id' => 1]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/settings/email-statuses', ['channel_id' => 1], ['account_details_changed' => true]],
            'GetInventorySettingsRequest' => [GetInventorySettingsRequest::class, 'v3', ['queryParams' => ['channel_id' => 1]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/settings/inventory', ['channel_id' => 1], null],
            'UpdateInventorySettingsRequest' => [UpdateInventorySettingsRequest::class, 'v3', ['payload' => ['product_out_of_stock_behavior' => 'label_option'], 'queryParams' => ['channel_id' => 1]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/settings/inventory', ['channel_id' => 1], ['product_out_of_stock_behavior' => 'label_option']],
            'GetInventoryNotificationsSettingsRequest' => [GetInventoryNotificationsSettingsRequest::class, 'v3', ['queryParams' => ['channel_id' => 1]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/settings/inventory/notifications', ['channel_id' => 1], null],
            'UpdateInventoryNotificationsSettingsRequest' => [UpdateInventoryNotificationsSettingsRequest::class, 'v3', ['payload' => ['low_stock_notification_address' => ['ops@example.com']], 'queryParams' => ['channel_id' => 1]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/settings/inventory/notifications', ['channel_id' => 1], ['low_stock_notification_address' => ['ops@example.com']]],
            'GetLogoSettingsRequest' => [GetLogoSettingsRequest::class, 'v3', ['queryParams' => ['channel_id' => 1]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/settings/logo', ['channel_id' => 1], null],
            'UpdateLogoSettingsRequest' => [UpdateLogoSettingsRequest::class, 'v3', ['payload' => ['logo_type' => 'text', 'logo_text' => 'My Store'], 'queryParams' => ['channel_id' => 1]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/settings/logo', ['channel_id' => 1], ['logo_type' => 'text', 'logo_text' => 'My Store']],
            'GetSearchFiltersSettingsRequest' => [GetSearchFiltersSettingsRequest::class, 'v3', ['queryParams' => ['channel_id' => 1]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/settings/search/filters', ['channel_id' => 1], null],
            'UpdateSearchFiltersSettingsRequest' => [UpdateSearchFiltersSettingsRequest::class, 'v3', ['payload' => [['id' => 'price', 'display_name' => 'Price', 'type' => 'price']], 'queryParams' => ['channel_id' => 1]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/settings/search/filters', ['channel_id' => 1], [['id' => 'price', 'display_name' => 'Price', 'type' => 'price']]],
            'GetAvailableSearchFiltersRequest' => [GetAvailableSearchFiltersRequest::class, 'v3', ['queryParams' => ['channel_id' => 1]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/settings/search/filters/available', ['channel_id' => 1], null],
            'GetSearchFilterContextsSettingsRequest' => [GetSearchFilterContextsSettingsRequest::class, 'v3', ['queryParams' => ['channel_id' => 1]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/settings/search/filters/contexts', ['channel_id' => 1], null],
            'UpdateSearchFilterContextsSettingsRequest' => [UpdateSearchFilterContextsSettingsRequest::class, 'v3', ['payload' => [['channel_id' => 1, 'category_id' => 18, 'data' => [['id' => 'price', 'type' => 'price']]]], 'queryParams' => ['channel_id' => 1]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/settings/search/filters/contexts', ['channel_id' => 1], [['channel_id' => 1, 'category_id' => 18, 'data' => [['id' => 'price', 'type' => 'price']]]]],
            'GetStoreLocaleSettingsRequest' => [GetStoreLocaleSettingsRequest::class, 'v3', ['queryParams' => ['channel_id' => 1]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/settings/store/locale', ['channel_id' => 1], null],
            'UpdateStoreLocaleSettingsRequest' => [UpdateStoreLocaleSettingsRequest::class, 'v3', ['payload' => ['default_shopper_language' => 'en-AU'], 'queryParams' => ['channel_id' => 1]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/settings/store/locale', ['channel_id' => 1], ['default_shopper_language' => 'en-AU']],
            'GetStoreProfileSettingsRequest' => [GetStoreProfileSettingsRequest::class, 'v3', ['queryParams' => ['channel_id' => 1]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/settings/store/profile', ['channel_id' => 1], null],
            'UpdateStoreProfileSettingsRequest' => [UpdateStoreProfileSettingsRequest::class, 'v3', ['payload' => ['store_name' => 'My Store', 'store_email' => 'hello@example.com'], 'queryParams' => ['channel_id' => 1]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/settings/store/profile', ['channel_id' => 1], ['store_name' => 'My Store', 'store_email' => 'hello@example.com']],
            'GetUnitsOfMeasurementSettingsRequest' => [GetUnitsOfMeasurementSettingsRequest::class, 'v3', ['queryParams' => ['channel_id' => 1]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/settings/store/units-of-measurement', ['channel_id' => 1], null],
            'UpdateUnitsOfMeasurementSettingsRequest' => [UpdateUnitsOfMeasurementSettingsRequest::class, 'v3', ['payload' => ['weight_measurement' => 'Kilograms', 'length_measurement' => 'Centimeters'], 'queryParams' => ['channel_id' => 1]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/settings/store/units-of-measurement', ['channel_id' => 1], ['weight_measurement' => 'Kilograms', 'length_measurement' => 'Centimeters']],
            'GetStorefrontCategorySettingsRequest' => [GetStorefrontCategorySettingsRequest::class, 'v3', ['queryParams' => ['channel_id' => 1]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/settings/storefront/category', ['channel_id' => 1], null],
            'UpdateStorefrontCategorySettingsRequest' => [UpdateStorefrontCategorySettingsRequest::class, 'v3', ['payload' => ['default_product_sort' => 'featured'], 'queryParams' => ['channel_id' => 1]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/settings/storefront/category', ['channel_id' => 1], ['default_product_sort' => 'featured']],
            'GetStorefrontProductSettingsRequest' => [GetStorefrontProductSettingsRequest::class, 'v3', ['queryParams' => ['channel_id' => 1]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/settings/storefront/product', ['channel_id' => 1], null],
            'UpdateStorefrontProductSettingsRequest' => [UpdateStorefrontProductSettingsRequest::class, 'v3', ['payload' => ['show_product_price' => true], 'queryParams' => ['channel_id' => 1]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/settings/storefront/product', ['channel_id' => 1], ['show_product_price' => true]],
            'GetStorefrontRobotsTxtSettingsRequest' => [GetStorefrontRobotsTxtSettingsRequest::class, 'v3', ['queryParams' => ['channel_id' => 1]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/settings/storefront/robotstxt', ['channel_id' => 1], null],
            'UpdateStorefrontRobotsTxtSettingsRequest' => [UpdateStorefrontRobotsTxtSettingsRequest::class, 'v3', ['payload' => ['robots_txt_ssl' => 'User-agent: *'], 'queryParams' => ['channel_id' => 1]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/settings/storefront/robotstxt', ['channel_id' => 1], ['robots_txt_ssl' => 'User-agent: *']],
            'GetStorefrontSearchSettingsRequest' => [GetStorefrontSearchSettingsRequest::class, 'v3', ['queryParams' => ['channel_id' => 1]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/settings/storefront/search', ['channel_id' => 1], null],
            'UpdateStorefrontSearchSettingsRequest' => [UpdateStorefrontSearchSettingsRequest::class, 'v3', ['payload' => ['content_product_sort' => 'relevance'], 'queryParams' => ['channel_id' => 1]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/settings/storefront/search', ['channel_id' => 1], ['content_product_sort' => 'relevance']],
            'GetStorefrontSecuritySettingsRequest' => [GetStorefrontSecuritySettingsRequest::class, 'v3', ['queryParams' => ['channel_id' => 1]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/settings/storefront/security', ['channel_id' => 1], null],
            'UpdateStorefrontSecuritySettingsRequest' => [UpdateStorefrontSecuritySettingsRequest::class, 'v3', ['payload' => ['hsts' => ['enabled' => true, 'max_age' => 31536000]], 'queryParams' => ['channel_id' => 1]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/settings/storefront/security', ['channel_id' => 1], ['hsts' => ['enabled' => true, 'max_age' => 31536000]]],
            'GetStorefrontSeoSettingsRequest' => [GetStorefrontSeoSettingsRequest::class, 'v3', ['queryParams' => ['channel_id' => 1]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/settings/storefront/seo', ['channel_id' => 1], null],
            'UpdateStorefrontSeoSettingsRequest' => [UpdateStorefrontSeoSettingsRequest::class, 'v3', ['payload' => ['page_title' => 'My Store', 'meta_description' => 'Quality goods'], 'queryParams' => ['channel_id' => 1]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/settings/storefront/seo', ['channel_id' => 1], ['page_title' => 'My Store', 'meta_description' => 'Quality goods']],
            'GetStorefrontStatusSettingsRequest' => [GetStorefrontStatusSettingsRequest::class, 'v3', ['queryParams' => ['channel_id' => 1]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/settings/storefront/status', ['channel_id' => 1], null],
            'UpdateStorefrontStatusSettingsRequest' => [UpdateStorefrontStatusSettingsRequest::class, 'v3', ['payload' => ['down_for_maintenance_message' => 'Back soon', 'prelaunch_password' => 'secret'], 'queryParams' => ['channel_id' => 1]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/settings/storefront/status', ['channel_id' => 1], ['down_for_maintenance_message' => 'Back soon', 'prelaunch_password' => 'secret']],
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
