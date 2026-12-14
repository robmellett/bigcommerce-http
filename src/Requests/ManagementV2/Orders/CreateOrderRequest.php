<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\ManagementV2\Orders;

use RobMellett\BigcommerceHttp\Data\ManagementV2\Orders\CreateOrderPayload;
use RobMellett\BigcommerceHttp\Data\ManagementV2\Orders\Order;
use RobMellett\BigcommerceHttp\Data\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create an Order.
 *
 * Send through the Management API v2 connector
 * (BigcommerceHttp::managementV2()).
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/orders
 */
class CreateOrderRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>|CreateOrderPayload  $payload  e.g. ['customer_id' => 0, 'billing_address' => ['first_name' => 'Jane', 'last_name' => 'Doe', 'email' => 'jane@example.com', 'country_iso2' => 'AU'], 'products' => [['product_id' => 123, 'quantity' => 1]]]
     */
    public function __construct(
        protected readonly array|CreateOrderPayload $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/orders';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload instanceof Payload ? $this->payload->toArray() : $this->payload;
    }

    public function createDtoFromResponse(Response $response): Order
    {
        return Order::fromArray($response->json());
    }
}
