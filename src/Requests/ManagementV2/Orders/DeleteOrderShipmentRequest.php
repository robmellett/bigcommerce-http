<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete a shipment on an Order.
 *
 * Send through the Management API v2 connector
 * (BigcommerceHttp::managementV2()).
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/orders
 */
class DeleteOrderShipmentRequest extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        protected readonly int $orderId,
        protected readonly int $shipmentId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/orders/{$this->orderId}/shipments/{$this->shipmentId}";
    }
}
