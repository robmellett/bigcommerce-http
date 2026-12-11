<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\ManagementV2\Shipping;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a single Shipping Method.
 *
 * Send through the Management API v2 connector
 * (BigcommerceHttp::managementV2()).
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/shipping-v2
 */
class GetShippingMethodRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly int $zoneId,
        protected readonly int $methodId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/shipping/zones/{$this->zoneId}/methods/{$this->methodId}";
    }
}
