<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get all Orders.
 *
 * Send through the Management API v2 connector
 * (BigcommerceHttp::managementV2()).
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/orders
 */
class GetOrdersRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['status_id' => 11, 'min_date_created' => '2026-01-01', 'sort' => 'date_created:desc', 'limit' => 50]
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/orders';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
