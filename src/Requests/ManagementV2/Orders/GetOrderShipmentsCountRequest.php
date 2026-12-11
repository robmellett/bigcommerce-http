<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a count of an Order's shipments.
 *
 * Send through the Management API v2 connector
 * (BigcommerceHttp::managementV2()).
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/orders
 */
class GetOrderShipmentsCountRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly int $orderId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/orders/{$this->orderId}/shipments/count";
    }
}
