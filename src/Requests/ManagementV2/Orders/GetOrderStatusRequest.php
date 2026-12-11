<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a single Order Status.
 *
 * Send through the Management API v2 connector
 * (BigcommerceHttp::managementV2()).
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/orders
 */
class GetOrderStatusRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly int $statusId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/order_statuses/{$this->statusId}";
    }
}
