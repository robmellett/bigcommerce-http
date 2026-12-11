<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Tests\Requests;

use PHPUnit\Framework\Attributes\DataProvider;
use RobMellett\BigcommerceHttp\Connectors\ManagementApiConnector;
use RobMellett\BigcommerceHttp\Requests\Management\Pages\CreatePagesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Pages\DeletePageRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Pages\DeletePagesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Pages\GetPageRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Pages\GetPagesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Pages\UpdatePageRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Pages\UpdatePagesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Redirects\CreateRedirectExportJobRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Redirects\DeleteRedirectsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Redirects\DownloadRedirectExportRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Redirects\GetRedirectExportEventsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Redirects\GetRedirectImportEventsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Redirects\GetRedirectImportExportJobsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Redirects\GetRedirectsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Redirects\UpsertRedirectsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Scripts\CreateScriptRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Scripts\DeleteScriptRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Scripts\GetScriptRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Scripts\GetScriptsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Scripts\UpdateScriptRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Sites\CreateSiteRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Sites\CreateSiteRouteRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Sites\DeleteSiteRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Sites\DeleteSiteRouteRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Sites\GetSiteCertificateRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Sites\GetSiteCertificatesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Sites\GetSiteRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Sites\GetSiteRouteRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Sites\GetSiteRoutesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Sites\GetSitesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Sites\UpdateSiteRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Sites\UpdateSiteRouteRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Sites\UpdateSiteRoutesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Sites\UpsertSiteCertificateRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Themes\ActivateThemeRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Themes\DeleteThemeRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Themes\DownloadThemeRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Themes\GetThemeConfigurationsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Themes\GetThemeCustomTemplatesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Themes\GetThemeJobRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Themes\GetThemeRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Themes\GetThemesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Themes\ValidateThemeConfigurationRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\CreatePlacementRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\CreateWidgetRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\CreateWidgetTemplateRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\DeletePlacementRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\DeleteWidgetRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\DeleteWidgetTemplateRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\GetContentRegionsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\GetPlacementRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\GetPlacementsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\GetWidgetRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\GetWidgetsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\GetWidgetTemplateRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\GetWidgetTemplatesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\PreviewWidgetTemplateRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\UpdatePlacementRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\UpdateWidgetRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Widgets\UpdateWidgetTemplateRequest;
use RobMellett\BigcommerceHttp\Tests\TestCase;
use Saloon\Enums\Method;
use Saloon\Http\Connector;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;
use Saloon\Http\Request;

/**
 * Behavioural tests for the Storefront Content requests: each one is sent through a
 * mocked connector and the method, URL, query string and JSON body that
 * would have reached BigCommerce are asserted.
 */
class StorefrontContentRequestsTest extends TestCase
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
            'GetSitesRequest' => [GetSitesRequest::class, 'v3', ['queryParams' => ['channel_id:in' => '1']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/sites', ['channel_id:in' => '1'], null],
            'CreateSiteRequest' => [CreateSiteRequest::class, 'v3', ['payload' => ['url' => 'https://shop.example.com', 'channel_id' => 2]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/sites', [], ['url' => 'https://shop.example.com', 'channel_id' => 2]],
            'GetSiteRequest' => [GetSiteRequest::class, 'v3', ['siteId' => 1000, 'queryParams' => ['include' => 'urls']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/sites/1000', ['include' => 'urls'], null],
            'UpdateSiteRequest' => [UpdateSiteRequest::class, 'v3', ['siteId' => 1000, 'payload' => ['url' => 'https://www.example.com']], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/sites/1000', [], ['url' => 'https://www.example.com']],
            'DeleteSiteRequest' => [DeleteSiteRequest::class, 'v3', ['siteId' => 1000], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/sites/1000', [], null],
            'GetSiteRoutesRequest' => [GetSiteRoutesRequest::class, 'v3', ['siteId' => 1000, 'queryParams' => ['type' => 'product']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/sites/1000/routes', ['type' => 'product'], null],
            'CreateSiteRouteRequest' => [CreateSiteRouteRequest::class, 'v3', ['siteId' => 1000, 'payload' => ['type' => 'product', 'matching' => '*', 'route' => '/p/{id}']], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/sites/1000/routes', [], ['type' => 'product', 'matching' => '*', 'route' => '/p/{id}']],
            'UpdateSiteRoutesRequest' => [UpdateSiteRoutesRequest::class, 'v3', ['siteId' => 1000, 'data' => [['id' => 14, 'route' => '/products/{id}']]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/sites/1000/routes', [], [['id' => 14, 'route' => '/products/{id}']]],
            'GetSiteRouteRequest' => [GetSiteRouteRequest::class, 'v3', ['siteId' => 1000, 'routeId' => 14], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/sites/1000/routes/14', [], null],
            'UpdateSiteRouteRequest' => [UpdateSiteRouteRequest::class, 'v3', ['siteId' => 1000, 'routeId' => 14, 'payload' => ['route' => '/products/{id}']], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/sites/1000/routes/14', [], ['route' => '/products/{id}']],
            'DeleteSiteRouteRequest' => [DeleteSiteRouteRequest::class, 'v3', ['siteId' => 1000, 'routeId' => 14], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/sites/1000/routes/14', [], null],
            'GetSiteCertificateRequest' => [GetSiteCertificateRequest::class, 'v3', ['siteId' => 1000], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/sites/1000/certificate', [], null],
            'UpsertSiteCertificateRequest' => [UpsertSiteCertificateRequest::class, 'v3', ['siteId' => 1000, 'payload' => ['certificate' => '-----BEGIN CERTIFICATE-----...', 'private_key' => '-----BEGIN PRIVATE KEY-----...']], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/sites/1000/certificate', [], ['certificate' => '-----BEGIN CERTIFICATE-----...', 'private_key' => '-----BEGIN PRIVATE KEY-----...']],
            'GetSiteCertificatesRequest' => [GetSiteCertificatesRequest::class, 'v3', ['queryParams' => ['limit' => 50]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/sites/certificates', ['limit' => 50], null],
            'GetRedirectsRequest' => [GetRedirectsRequest::class, 'v3', ['queryParams' => ['site_id' => 1000, 'keyword' => 'old']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/storefront/redirects', ['site_id' => 1000, 'keyword' => 'old'], null],
            'UpsertRedirectsRequest' => [UpsertRedirectsRequest::class, 'v3', ['data' => [['from_path' => '/old-page', 'site_id' => 1000, 'to' => ['type' => 'url', 'url' => 'https://example.com/new-page']]]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/storefront/redirects', [], [['from_path' => '/old-page', 'site_id' => 1000, 'to' => ['type' => 'url', 'url' => 'https://example.com/new-page']]]],
            'DeleteRedirectsRequest' => [DeleteRedirectsRequest::class, 'v3', ['queryParams' => ['id:in' => '1,2']], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/storefront/redirects', ['id:in' => '1,2'], null],
            'GetRedirectImportExportJobsRequest' => [GetRedirectImportExportJobsRequest::class, 'v3', ['queryParams' => ['limit' => 50]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/storefront/redirects/imex/jobs', ['limit' => 50], null],
            'CreateRedirectExportJobRequest' => [CreateRedirectExportJobRequest::class, 'v3', ['payload' => ['site_id' => 1000, 'include_dynamic_target_urls' => true]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/storefront/redirects/imex/export', [], ['site_id' => 1000, 'include_dynamic_target_urls' => true]],
            'GetRedirectExportEventsRequest' => [GetRedirectExportEventsRequest::class, 'v3', ['uuid' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b'], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/storefront/redirects/imex/export/5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b/events', [], null],
            'GetRedirectImportEventsRequest' => [GetRedirectImportEventsRequest::class, 'v3', ['uuid' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b'], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/storefront/redirects/imex/import/5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b/events', [], null],
            'DownloadRedirectExportRequest' => [DownloadRedirectExportRequest::class, 'v3', ['uuid' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b'], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/storefront/redirects/imex/export/5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b/download', [], null],
            'GetPagesRequest' => [GetPagesRequest::class, 'v3', ['queryParams' => ['channel_id' => 1, 'is_visible' => true]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/content/pages', ['channel_id' => 1, 'is_visible' => true], null],
            'CreatePagesRequest' => [CreatePagesRequest::class, 'v3', ['data' => [['name' => 'About us', 'type' => 'page', 'body' => '<p>Hello</p>', 'is_visible' => true, 'channel_id' => 1]]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/content/pages', [], [['name' => 'About us', 'type' => 'page', 'body' => '<p>Hello</p>', 'is_visible' => true, 'channel_id' => 1]]],
            'UpdatePagesRequest' => [UpdatePagesRequest::class, 'v3', ['data' => [['id' => 25, 'name' => 'About']]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/content/pages', [], [['id' => 25, 'name' => 'About']]],
            'DeletePagesRequest' => [DeletePagesRequest::class, 'v3', ['queryParams' => ['id:in' => '25,26']], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/content/pages', ['id:in' => '25,26'], null],
            'GetPageRequest' => [GetPageRequest::class, 'v3', ['pageId' => 25], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/content/pages/25', [], null],
            'UpdatePageRequest' => [UpdatePageRequest::class, 'v3', ['pageId' => 25, 'payload' => ['body' => '<p>Updated</p>']], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/content/pages/25', [], ['body' => '<p>Updated</p>']],
            'DeletePageRequest' => [DeletePageRequest::class, 'v3', ['pageId' => 25], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/content/pages/25', [], null],
            'GetScriptsRequest' => [GetScriptsRequest::class, 'v3', ['queryParams' => ['channel_id:in' => '1']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/content/scripts', ['channel_id:in' => '1'], null],
            'CreateScriptRequest' => [CreateScriptRequest::class, 'v3', ['payload' => ['name' => 'Analytics', 'kind' => 'src', 'src' => 'https://example.com/analytics.js', 'load_method' => 'default', 'location' => 'footer', 'visibility' => 'all_pages', 'consent_category' => 'analytics']], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/content/scripts', [], ['name' => 'Analytics', 'kind' => 'src', 'src' => 'https://example.com/analytics.js', 'load_method' => 'default', 'location' => 'footer', 'visibility' => 'all_pages', 'consent_category' => 'analytics']],
            'GetScriptRequest' => [GetScriptRequest::class, 'v3', ['uuid' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b'], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/content/scripts/5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', [], null],
            'UpdateScriptRequest' => [UpdateScriptRequest::class, 'v3', ['uuid' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', 'payload' => ['enabled' => false]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/content/scripts/5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', [], ['enabled' => false]],
            'DeleteScriptRequest' => [DeleteScriptRequest::class, 'v3', ['uuid' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b'], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/content/scripts/5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', [], null],
            'GetWidgetTemplatesRequest' => [GetWidgetTemplatesRequest::class, 'v3', ['queryParams' => ['limit' => 50]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/content/widget-templates', ['limit' => 50], null],
            'CreateWidgetTemplateRequest' => [CreateWidgetTemplateRequest::class, 'v3', ['payload' => ['name' => 'Banner', 'template' => '<h1>{{title}}</h1>']], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/content/widget-templates', [], ['name' => 'Banner', 'template' => '<h1>{{title}}</h1>']],
            'GetWidgetTemplateRequest' => [GetWidgetTemplateRequest::class, 'v3', ['uuid' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b'], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/content/widget-templates/5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', [], null],
            'UpdateWidgetTemplateRequest' => [UpdateWidgetTemplateRequest::class, 'v3', ['uuid' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', 'payload' => ['template' => '<h2>{{title}}</h2>']], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/content/widget-templates/5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', [], ['template' => '<h2>{{title}}</h2>']],
            'DeleteWidgetTemplateRequest' => [DeleteWidgetTemplateRequest::class, 'v3', ['uuid' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b'], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/content/widget-templates/5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', [], null],
            'PreviewWidgetTemplateRequest' => [PreviewWidgetTemplateRequest::class, 'v3', ['uuid' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', 'payload' => ['widget_configuration' => ['title' => 'Summer sale']]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/content/widget-templates/5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b/preview', [], ['widget_configuration' => ['title' => 'Summer sale']]],
            'GetWidgetsRequest' => [GetWidgetsRequest::class, 'v3', ['queryParams' => ['limit' => 50]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/content/widgets', ['limit' => 50], null],
            'CreateWidgetRequest' => [CreateWidgetRequest::class, 'v3', ['payload' => ['name' => 'Summer banner', 'widget_template_uuid' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', 'widget_configuration' => ['title' => 'Summer sale']]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/content/widgets', [], ['name' => 'Summer banner', 'widget_template_uuid' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', 'widget_configuration' => ['title' => 'Summer sale']]],
            'GetWidgetRequest' => [GetWidgetRequest::class, 'v3', ['uuid' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b'], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/content/widgets/5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', [], null],
            'UpdateWidgetRequest' => [UpdateWidgetRequest::class, 'v3', ['uuid' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', 'payload' => ['widget_configuration' => ['title' => 'Winter sale']]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/content/widgets/5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', [], ['widget_configuration' => ['title' => 'Winter sale']]],
            'DeleteWidgetRequest' => [DeleteWidgetRequest::class, 'v3', ['uuid' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b'], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/content/widgets/5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', [], null],
            'GetPlacementsRequest' => [GetPlacementsRequest::class, 'v3', ['queryParams' => ['limit' => 50]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/content/placements', ['limit' => 50], null],
            'CreatePlacementRequest' => [CreatePlacementRequest::class, 'v3', ['payload' => ['widget_uuid' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', 'template_file' => 'pages/home', 'region' => 'home_below_menu', 'status' => 'active']], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/content/placements', [], ['widget_uuid' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', 'template_file' => 'pages/home', 'region' => 'home_below_menu', 'status' => 'active']],
            'GetPlacementRequest' => [GetPlacementRequest::class, 'v3', ['uuid' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b'], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/content/placements/5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', [], null],
            'UpdatePlacementRequest' => [UpdatePlacementRequest::class, 'v3', ['uuid' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', 'payload' => ['status' => 'inactive']], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/content/placements/5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', [], ['status' => 'inactive']],
            'DeletePlacementRequest' => [DeletePlacementRequest::class, 'v3', ['uuid' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b'], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/content/placements/5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', [], null],
            'GetContentRegionsRequest' => [GetContentRegionsRequest::class, 'v3', ['queryParams' => ['templateFile' => 'pages/home']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/content/regions', ['templateFile' => 'pages/home'], null],
            'GetThemesRequest' => [GetThemesRequest::class, 'v3', ['queryParams' => ['limit' => 50]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/themes', ['limit' => 50], null],
            'GetThemeRequest' => [GetThemeRequest::class, 'v3', ['uuid' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b'], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/themes/5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', [], null],
            'DeleteThemeRequest' => [DeleteThemeRequest::class, 'v3', ['uuid' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b'], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/themes/5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', [], null],
            'DownloadThemeRequest' => [DownloadThemeRequest::class, 'v3', ['uuid' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', 'payload' => ['which' => 'last_activated']], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/themes/5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b/actions/download', [], ['which' => 'last_activated']],
            'ActivateThemeRequest' => [ActivateThemeRequest::class, 'v3', ['payload' => ['variation_id' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', 'which' => 'original']], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/themes/actions/activate', [], ['variation_id' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', 'which' => 'original']],
            'GetThemeJobRequest' => [GetThemeJobRequest::class, 'v3', ['jobId' => 'job-123'], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/themes/jobs/job-123', [], null],
            'GetThemeConfigurationsRequest' => [GetThemeConfigurationsRequest::class, 'v3', ['uuid' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', 'queryParams' => ['channel_id:in' => '1']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/themes/5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b/configurations', ['channel_id:in' => '1'], null],
            'ValidateThemeConfigurationRequest' => [ValidateThemeConfigurationRequest::class, 'v3', ['uuid' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', 'payload' => ['variation_id' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', 'settings' => ['color-primary' => '#000000']]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/themes/5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b/configurations/validate', [], ['variation_id' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', 'settings' => ['color-primary' => '#000000']]],
            'GetThemeCustomTemplatesRequest' => [GetThemeCustomTemplatesRequest::class, 'v3', ['versionUuid' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b'], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/themes/custom-templates/5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', [], null],
        ];
    }

    private function connector(string $name): Connector
    {
        return match ($name) {
            'v3' => new ManagementApiConnector(storeHash: 'abc123', accessToken: 'token'),
        };
    }
}
