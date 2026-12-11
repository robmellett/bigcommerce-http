<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\ManagementV2\Coupons;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get all legacy Coupons.
 *
 * Send through the Management API v2 connector
 * (BigcommerceHttp::managementV2()).
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/marketing/coupons
 */
class GetCouponsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['code' => 'SAVE10']
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/coupons';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
