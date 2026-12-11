<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Tests\Requests;

use PHPUnit\Framework\Attributes\DataProvider;
use RobMellett\BigcommerceHttp\Connectors\ManagementApiConnector;
use RobMellett\BigcommerceHttp\Requests\Management\Webhooks\CreateWebhookRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Webhooks\DeleteWebhookRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Webhooks\GetWebhookRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Webhooks\GetWebhooksAdminRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Webhooks\GetWebhooksRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Webhooks\UpdateWebhookRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Webhooks\UpdateWebhooksAdminRequest;
use RobMellett\BigcommerceHttp\Tests\TestCase;
use Saloon\Enums\Method;
use Saloon\Http\Connector;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;
use Saloon\Http\Request;

/**
 * Behavioural tests for the Webhooks requests: each one is sent through a
 * mocked connector and the method, URL, query string and JSON body that
 * would have reached BigCommerce are asserted.
 */
class WebhookRequestsTest extends TestCase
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
            'GetWebhooksRequest' => [GetWebhooksRequest::class, 'v3', ['queryParams' => ['is_active' => true, 'scope' => 'store/order/*']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/hooks', ['is_active' => true, 'scope' => 'store/order/*'], null],
            'CreateWebhookRequest' => [CreateWebhookRequest::class, 'v3', ['payload' => ['scope' => 'store/order/created', 'destination' => 'https://example.com/webhooks/bigcommerce', 'is_active' => true, 'headers' => ['X-Secret' => 'shh']]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/hooks', [], ['scope' => 'store/order/created', 'destination' => 'https://example.com/webhooks/bigcommerce', 'is_active' => true, 'headers' => ['X-Secret' => 'shh']]],
            'GetWebhookRequest' => [GetWebhookRequest::class, 'v3', ['webhookId' => 22], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/hooks/22', [], null],
            'UpdateWebhookRequest' => [UpdateWebhookRequest::class, 'v3', ['webhookId' => 22, 'payload' => ['is_active' => false]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/hooks/22', [], ['is_active' => false]],
            'DeleteWebhookRequest' => [DeleteWebhookRequest::class, 'v3', ['webhookId' => 22], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/hooks/22', [], null],
            'GetWebhooksAdminRequest' => [GetWebhooksAdminRequest::class, 'v3', ['queryParams' => ['is_active' => false]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/hooks/admin', ['is_active' => false], null],
            'UpdateWebhooksAdminRequest' => [UpdateWebhooksAdminRequest::class, 'v3', ['payload' => ['emails' => ['dev@example.com']]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/hooks/admin', [], ['emails' => ['dev@example.com']]],
        ];
    }

    private function connector(string $name): Connector
    {
        return match ($name) {
            'v3' => new ManagementApiConnector(storeHash: 'abc123', accessToken: 'token'),
        };
    }
}
