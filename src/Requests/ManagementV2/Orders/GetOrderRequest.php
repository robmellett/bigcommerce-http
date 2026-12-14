<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders;

use RobMellett\BigcommerceHttp\Data\ManagementV2\Orders\Order;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

/**
 * Get a single Order.
 *
 * Send through the Management API v2 connector
 * (BigcommerceHttp::managementV2()).
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/orders
 */
class GetOrderRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['include' => 'consignments']
     */
    public function __construct(
        protected readonly int $orderId,
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/orders/{$this->orderId}";
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }

    public function createDtoFromResponse(Response $response): Order
    {
        return Order::fromArray($response->json());
    }
}
