<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders;

use RobMellett\BigcommerceHttp\Data\ManagementV2\Orders\OrderProduct;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

/**
 * Get a single product on an Order. `productId` is the order product ID, not
 * the catalog product ID.
 *
 * Send through the Management API v2 connector
 * (BigcommerceHttp::managementV2()).
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/orders
 */
class GetOrderProductRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly int $orderId,
        protected readonly int $productId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/orders/{$this->orderId}/products/{$this->productId}";
    }

    public function createDtoFromResponse(Response $response): OrderProduct
    {
        return OrderProduct::fromArray($response->json());
    }
}
