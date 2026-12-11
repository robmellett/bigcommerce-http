<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\ManagementV2\Coupons;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create a legacy Coupon.
 *
 * Send through the Management API v2 connector
 * (BigcommerceHttp::managementV2()).
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/marketing/coupons
 */
class CreateCouponRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['name' => '10% off', 'code' => 'SAVE10', 'type' => 'percentage_discount', 'amount' => '10', 'applies_to' => ['entity' => 'categories', 'ids' => [0]]]
     */
    public function __construct(
        protected readonly array $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/coupons';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
