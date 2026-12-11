<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get an Order's consignments.
 *
 * Send through the Management API v2 connector
 * (BigcommerceHttp::managementV2()).
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/orders
 */
class GetOrderConsignmentsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['include' => 'line_items']
     */
    public function __construct(
        protected readonly int $orderId,
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/orders/{$this->orderId}/consignments";
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
