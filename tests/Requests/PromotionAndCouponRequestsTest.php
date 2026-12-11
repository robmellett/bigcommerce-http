<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Tests\Requests;

use PHPUnit\Framework\Attributes\DataProvider;
use RobMellett\BigcommerceHttp\Connectors\ManagementApiConnector;
use RobMellett\BigcommerceHttp\Connectors\ManagementApiV2Connector;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Coupons\CreateCouponRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Coupons\DeleteCouponRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Coupons\DeleteCouponsRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Coupons\GetCouponsCountRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Coupons\GetCouponsRequest;
use RobMellett\BigcommerceHttp\Requests\ManagementV2\Coupons\UpdateCouponRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\ArchivePromotionsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\CreatePromotionCodeRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\CreatePromotionRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\DeletePromotionCodeByCodeRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\DeletePromotionCodeRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\DeletePromotionCodesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\DeletePromotionRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\DeletePromotionsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\GeneratePromotionCodesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\GetLatestPromotionTaskRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\GetPromotionCodeByCodeRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\GetPromotionCodesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\GetPromotionRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\GetPromotionSettingsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\GetPromotionsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\ImportPromotionCodesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\ReschedulePromotionCodesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\UnarchivePromotionsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\UpdatePromotionRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Promotions\UpdatePromotionSettingsRequest;
use RobMellett\BigcommerceHttp\Tests\TestCase;
use Saloon\Enums\Method;
use Saloon\Http\Connector;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;
use Saloon\Http\Request;

/**
 * Behavioural tests for the Promotions and Coupons requests: each one is sent through a
 * mocked connector and the method, URL, query string and JSON body that
 * would have reached BigCommerce are asserted.
 */
class PromotionAndCouponRequestsTest extends TestCase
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
            'GetPromotionsRequest' => [GetPromotionsRequest::class, 'v3', ['queryParams' => ['status' => 'ENABLED', 'redemption_type' => 'COUPON']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/promotions', ['status' => 'ENABLED', 'redemption_type' => 'COUPON'], null],
            'CreatePromotionRequest' => [CreatePromotionRequest::class, 'v3', ['payload' => ['name' => '10% off orders over $100', 'redemption_type' => 'AUTOMATIC', 'rules' => [['action' => ['cart_value' => ['discount' => ['percentage_amount' => 10]]], 'condition' => ['cart' => ['minimum_spend' => 100]]]]]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/promotions', [], ['name' => '10% off orders over $100', 'redemption_type' => 'AUTOMATIC', 'rules' => [['action' => ['cart_value' => ['discount' => ['percentage_amount' => 10]]], 'condition' => ['cart' => ['minimum_spend' => 100]]]]]],
            'DeletePromotionsRequest' => [DeletePromotionsRequest::class, 'v3', ['queryParams' => ['id:in' => '12,13']], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/promotions', ['id:in' => '12,13'], null],
            'ArchivePromotionsRequest' => [ArchivePromotionsRequest::class, 'v3', ['ids' => [12, 13]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/promotions/archive', [], [12, 13]],
            'UnarchivePromotionsRequest' => [UnarchivePromotionsRequest::class, 'v3', ['ids' => [12, 13]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/promotions/unarchive', [], [12, 13]],
            'GetLatestPromotionTaskRequest' => [GetLatestPromotionTaskRequest::class, 'v3', [], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/promotions/latest-task', [], null],
            'GetPromotionRequest' => [GetPromotionRequest::class, 'v3', ['promotionId' => 12], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/promotions/12', [], null],
            'UpdatePromotionRequest' => [UpdatePromotionRequest::class, 'v3', ['promotionId' => 12, 'payload' => ['status' => 'DISABLED']], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/promotions/12', [], ['status' => 'DISABLED']],
            'DeletePromotionRequest' => [DeletePromotionRequest::class, 'v3', ['promotionId' => 12], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/promotions/12', [], null],
            'GetPromotionCodesRequest' => [GetPromotionCodesRequest::class, 'v3', ['promotionId' => 12, 'queryParams' => ['limit' => 50]], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/promotions/12/codes', ['limit' => 50], null],
            'CreatePromotionCodeRequest' => [CreatePromotionCodeRequest::class, 'v3', ['promotionId' => 12, 'payload' => ['code' => 'SAVE10', 'max_uses' => 100, 'max_uses_per_customer' => 1]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/promotions/12/codes', [], ['code' => 'SAVE10', 'max_uses' => 100, 'max_uses_per_customer' => 1]],
            'DeletePromotionCodesRequest' => [DeletePromotionCodesRequest::class, 'v3', ['promotionId' => 12, 'queryParams' => ['id:in' => '77,78']], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/promotions/12/codes', ['id:in' => '77,78'], null],
            'GeneratePromotionCodesRequest' => [GeneratePromotionCodesRequest::class, 'v3', ['promotionId' => 12, 'payload' => ['batch_size' => 100, 'prefix' => 'XMAS-', 'max_uses' => 1]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/promotions/12/codegen', [], ['batch_size' => 100, 'prefix' => 'XMAS-', 'max_uses' => 1]],
            'ImportPromotionCodesRequest' => [ImportPromotionCodesRequest::class, 'v3', ['promotionId' => 12, 'payload' => ['codes' => ['SAVE10A', 'SAVE10B'], 'max_uses' => 1]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v3/promotions/12/import-codes', [], ['codes' => ['SAVE10A', 'SAVE10B'], 'max_uses' => 1]],
            'ReschedulePromotionCodesRequest' => [ReschedulePromotionCodesRequest::class, 'v3', ['promotionId' => 12, 'payload' => ['ids' => [77, 78], 'start_date' => '2026-12-20T00:00:00+00:00', 'end_date' => '2027-01-05T00:00:00+00:00']], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/promotions/12/reschedulecodes', [], ['ids' => [77, 78], 'start_date' => '2026-12-20T00:00:00+00:00', 'end_date' => '2027-01-05T00:00:00+00:00']],
            'GetPromotionCodeByCodeRequest' => [GetPromotionCodeByCodeRequest::class, 'v3', ['queryParams' => ['code' => 'SAVE10']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/promotions/codes', ['code' => 'SAVE10'], null],
            'DeletePromotionCodeByCodeRequest' => [DeletePromotionCodeByCodeRequest::class, 'v3', ['queryParams' => ['code' => 'SAVE10']], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/promotions/codes', ['code' => 'SAVE10'], null],
            'DeletePromotionCodeRequest' => [DeletePromotionCodeRequest::class, 'v3', ['promotionId' => 12, 'codeId' => 77], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v3/promotions/12/codes/77', [], null],
            'GetPromotionSettingsRequest' => [GetPromotionSettingsRequest::class, 'v3', [], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v3/promotions/settings', [], null],
            'UpdatePromotionSettingsRequest' => [UpdatePromotionSettingsRequest::class, 'v3', ['payload' => ['promotions_triggered_by_codes_and_automatic_can_be_applied_together' => true]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v3/promotions/settings', [], ['promotions_triggered_by_codes_and_automatic_can_be_applied_together' => true]],
            'GetCouponsRequest' => [GetCouponsRequest::class, 'v2', ['queryParams' => ['code' => 'SAVE10']], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v2/coupons', ['code' => 'SAVE10'], null],
            'CreateCouponRequest' => [CreateCouponRequest::class, 'v2', ['payload' => ['name' => '10% off', 'code' => 'SAVE10', 'type' => 'percentage_discount', 'amount' => '10', 'applies_to' => ['entity' => 'categories', 'ids' => [0]]]], Method::POST, 'https://api.bigcommerce.com/stores/abc123/v2/coupons', [], ['name' => '10% off', 'code' => 'SAVE10', 'type' => 'percentage_discount', 'amount' => '10', 'applies_to' => ['entity' => 'categories', 'ids' => [0]]]],
            'DeleteCouponsRequest' => [DeleteCouponsRequest::class, 'v2', ['queryParams' => ['id:in' => '15,16']], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v2/coupons', ['id:in' => '15,16'], null],
            'GetCouponsCountRequest' => [GetCouponsCountRequest::class, 'v2', [], Method::GET, 'https://api.bigcommerce.com/stores/abc123/v2/coupons/count', [], null],
            'UpdateCouponRequest' => [UpdateCouponRequest::class, 'v2', ['couponId' => 15, 'payload' => ['enabled' => false]], Method::PUT, 'https://api.bigcommerce.com/stores/abc123/v2/coupons/15', [], ['enabled' => false]],
            'DeleteCouponRequest' => [DeleteCouponRequest::class, 'v2', ['couponId' => 15], Method::DELETE, 'https://api.bigcommerce.com/stores/abc123/v2/coupons/15', [], null],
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
