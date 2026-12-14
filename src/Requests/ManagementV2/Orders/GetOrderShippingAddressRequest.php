<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders;

use RobMellett\BigcommerceHttp\Data\ManagementV2\Orders\OrderShippingAddress;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

/**
 * Get a single shipping address on an Order.
 *
 * Send through the Management API v2 connector
 * (BigcommerceHttp::managementV2()).
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/orders
 */
class GetOrderShippingAddressRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly int $orderId,
        protected readonly int $shippingAddressId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/orders/{$this->orderId}/shipping_addresses/{$this->shippingAddressId}";
    }

    public function createDtoFromResponse(Response $response): OrderShippingAddress
    {
        return OrderShippingAddress::fromArray($response->json());
    }
}
