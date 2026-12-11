<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\ManagementV2\Coupons;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a count of legacy Coupons.
 *
 * Send through the Management API v2 connector
 * (BigcommerceHttp::managementV2()).
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/marketing/coupons
 */
class GetCouponsCountRequest extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/coupons/count';
    }
}
