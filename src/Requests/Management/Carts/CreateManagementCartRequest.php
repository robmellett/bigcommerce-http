<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Carts;

use RobMellett\BigcommerceHttp\Data\Management\Carts\Cart;
use RobMellett\BigcommerceHttp\Data\Management\Carts\CreateCartPayload;
use RobMellett\BigcommerceHttp\Data\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create a Cart.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/carts
 */
class CreateManagementCartRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>|CreateCartPayload  $payload  e.g. ['customer_id' => 11, 'channel_id' => 1, 'line_items' => [['product_id' => 123, 'variant_id' => 456, 'quantity' => 1]]]
     * @param  array<string, mixed>|null  $queryParams  e.g. ['include' => 'redirect_urls']
     */
    public function __construct(
        protected readonly array|CreateCartPayload $payload,
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/carts';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload instanceof Payload ? $this->payload->toArray() : $this->payload;
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }

    public function createDtoFromResponse(Response $response): Cart
    {
        return Cart::fromArray($response->json('data'));
    }
}
