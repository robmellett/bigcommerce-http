<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Tests\Requests;

use PHPUnit\Framework\Attributes\DataProvider;
use RobMellett\BigcommerceHttp\Connectors\ManagementApiConnector;
use RobMellett\BigcommerceHttp\Connectors\PaymentsApiConnector;
use RobMellett\BigcommerceHttp\Requests\Management\AbandonedCarts\CreateAbandonedCartEmailTemplateRequest;
use RobMellett\BigcommerceHttp\Requests\Management\AbandonedCarts\DeleteAbandonedCartEmailTemplateRequest;
use RobMellett\BigcommerceHttp\Requests\Management\AbandonedCarts\GetAbandonedCartEmailSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\AbandonedCarts\GetAbandonedCartEmailTemplateRequest;
use RobMellett\BigcommerceHttp\Requests\Management\AbandonedCarts\GetAbandonedCartEmailTemplatesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\AbandonedCarts\GetAbandonedCartRequest;
use RobMellett\BigcommerceHttp\Requests\Management\AbandonedCarts\GetAbandonedCartSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\AbandonedCarts\GetChannelAbandonedCartSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\AbandonedCarts\GetDefaultAbandonedCartEmailTemplateRequest;
use RobMellett\BigcommerceHttp\Requests\Management\AbandonedCarts\UpdateAbandonedCartEmailSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\AbandonedCarts\UpdateAbandonedCartEmailTemplateRequest;
use RobMellett\BigcommerceHttp\Requests\Management\AbandonedCarts\UpdateAbandonedCartSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\AbandonedCarts\UpdateChannelAbandonedCartSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Payments\CreatePaymentAccessTokenRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Payments\GetAcceptedPaymentMethodsRequest;
use RobMellett\BigcommerceHttp\Requests\Payments\ProcessPaymentRequest;
use RobMellett\BigcommerceHttp\Tests\TestCase;
use Saloon\Enums\Method;
use Saloon\Http\Connector;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;
use Saloon\Http\Request;

/**
 * Behavioural tests for the Payments and Abandoned Carts requests: each one is sent through a
 * mocked connector and the method, URL, query string and JSON body that
 * would have reached BigCommerce are asserted.
 */
class PaymentAndAbandonedCartRequestsTest extends TestCase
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
            'CreatePaymentAccessTokenRequest' => [CreatePaymentAccessTokenRequest::class, 'v3', ['payload' => ['order' => ['id' => 100, 'is_recurring' => false]]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/payments/access_tokens', [], ['order' => ['id' => 100, 'is_recurring' => false]]],
            'GetAcceptedPaymentMethodsRequest' => [GetAcceptedPaymentMethodsRequest::class, 'v3', ['queryParams' => ['order_id' => 100]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/payments/methods', ['order_id' => 100], null],
            'ProcessPaymentRequest' => [ProcessPaymentRequest::class, 'payments', ['payload' => ['payment' => ['instrument' => ['type' => 'stored_card', 'token' => 'abc'], 'payment_method_id' => 'stripe.card']]], Method::POST, 'https://payments.bigcommerce.com/stores/abc123/payments', [], ['payment' => ['instrument' => ['type' => 'stored_card', 'token' => 'abc'], 'payment_method_id' => 'stripe.card']]],
            'GetAbandonedCartRequest' => [GetAbandonedCartRequest::class, 'v3', ['token' => 'abc123'], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/abandoned-carts/abc123', [], null],
            'GetAbandonedCartSettingsRequest' => [GetAbandonedCartSettingsRequest::class, 'v3', [], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/abandoned-carts/settings', [], null],
            'UpdateAbandonedCartSettingsRequest' => [UpdateAbandonedCartSettingsRequest::class, 'v3', ['payload' => ['enable_notification' => true, 'notify_at_minutes' => 60]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/abandoned-carts/settings', [], ['enable_notification' => true, 'notify_at_minutes' => 60]],
            'GetChannelAbandonedCartSettingsRequest' => [GetChannelAbandonedCartSettingsRequest::class, 'v3', ['channelId' => 1], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/abandoned-carts/settings/channels/1', [], null],
            'UpdateChannelAbandonedCartSettingsRequest' => [UpdateChannelAbandonedCartSettingsRequest::class, 'v3', ['channelId' => 1, 'payload' => ['enable_notification' => false]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/abandoned-carts/settings/channels/1', [], ['enable_notification' => false]],
            'GetAbandonedCartEmailTemplatesRequest' => [GetAbandonedCartEmailTemplatesRequest::class, 'v3', ['queryParams' => ['channel_id' => 1]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/marketing/abandoned-cart-emails', ['channel_id' => 1], null],
            'CreateAbandonedCartEmailTemplateRequest' => [CreateAbandonedCartEmailTemplateRequest::class, 'v3', ['payload' => ['notify_at_minutes' => 60, 'email_subject' => 'You left something behind', 'is_active' => true], 'queryParams' => ['channel_id' => 1]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/marketing/abandoned-cart-emails', ['channel_id' => 1], ['notify_at_minutes' => 60, 'email_subject' => 'You left something behind', 'is_active' => true]],
            'GetAbandonedCartEmailTemplateRequest' => [GetAbandonedCartEmailTemplateRequest::class, 'v3', ['emailTemplateId' => 5, 'queryParams' => ['channel_id' => 1]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/marketing/abandoned-cart-emails/5', ['channel_id' => 1], null],
            'UpdateAbandonedCartEmailTemplateRequest' => [UpdateAbandonedCartEmailTemplateRequest::class, 'v3', ['emailTemplateId' => 5, 'payload' => ['email_subject' => 'Still thinking it over?'], 'queryParams' => ['channel_id' => 1]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/marketing/abandoned-cart-emails/5', ['channel_id' => 1], ['email_subject' => 'Still thinking it over?']],
            'DeleteAbandonedCartEmailTemplateRequest' => [DeleteAbandonedCartEmailTemplateRequest::class, 'v3', ['emailTemplateId' => 5, 'queryParams' => ['channel_id' => 1]], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/marketing/abandoned-cart-emails/5', ['channel_id' => 1], null],
            'GetDefaultAbandonedCartEmailTemplateRequest' => [GetDefaultAbandonedCartEmailTemplateRequest::class, 'v3', ['queryParams' => ['channel_id' => 1]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/marketing/abandoned-cart-emails/default', ['channel_id' => 1], null],
            'GetAbandonedCartEmailSettingsRequest' => [GetAbandonedCartEmailSettingsRequest::class, 'v3', ['queryParams' => ['channel_id' => 1]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/marketing/abandoned-cart-emails/settings', ['channel_id' => 1], null],
            'UpdateAbandonedCartEmailSettingsRequest' => [UpdateAbandonedCartEmailSettingsRequest::class, 'v3', ['payload' => ['use_global' => false], 'queryParams' => ['channel_id' => 1]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/marketing/abandoned-cart-emails/settings', ['channel_id' => 1], ['use_global' => false]],
        ];
    }

    private function connector(string $name): Connector
    {
        return match ($name) {
            'payments' => new PaymentsApiConnector(storeHash: 'abc123', paymentAccessToken: 'pat'),
            'v3' => new ManagementApiConnector(storeHash: 'abc123', accessToken: 'token'),
        };
    }
}
