<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders;

use RobMellett\BigcommerceHttp\Data\ManagementV2\Orders\OrderShippingAddress;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

/**
 * Get an Order's shipping addresses.
 *
 * Send through the Management API v2 connector
 * (BigcommerceHttp::managementV2()).
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/orders
 */
class GetOrderShippingAddressesRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['limit' => 50]
     */
    public function __construct(
        protected readonly int $orderId,
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/orders/{$this->orderId}/shipping_addresses";
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }

    /**
     * @return list<OrderShippingAddress>
     */
    public function createDtoFromResponse(Response $response): array
    {
        return array_values(array_map(OrderShippingAddress::fromArray(...), $response->json()));
    }
}
