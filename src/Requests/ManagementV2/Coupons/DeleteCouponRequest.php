<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\ManagementV2\Coupons;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete a legacy Coupon.
 *
 * Send through the Management API v2 connector
 * (BigcommerceHttp::managementV2()).
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/marketing/coupons
 */
class DeleteCouponRequest extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        protected readonly int $couponId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/coupons/{$this->couponId}";
    }
}
