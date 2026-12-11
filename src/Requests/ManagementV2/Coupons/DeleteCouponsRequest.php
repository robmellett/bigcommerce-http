<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\ManagementV2\Coupons;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete legacy Coupons matching the given filters.
 *
 * Send through the Management API v2 connector
 * (BigcommerceHttp::managementV2()).
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/marketing/coupons
 */
class DeleteCouponsRequest extends Request
{
    protected Method $method = Method::DELETE;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['id:in' => '15,16']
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
