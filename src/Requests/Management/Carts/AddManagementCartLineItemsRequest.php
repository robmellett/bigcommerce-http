<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Carts;

use RobMellett\BigcommerceHttp\Data\Management\Carts\AddCartLineItemsPayload;
use RobMellett\BigcommerceHttp\Data\Management\Carts\Cart;
use RobMellett\BigcommerceHttp\Data\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Add line items to a Cart.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/carts
 */
class AddManagementCartLineItemsRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>|AddCartLineItemsPayload  $payload  e.g. ['line_items' => [['product_id' => 124, 'quantity' => 2]]]
     * @param  array<string, mixed>|null  $queryParams  e.g. ['include' => 'redirect_urls']
     */
    public function __construct(
        protected readonly string $cartId,
        protected readonly array|AddCartLineItemsPayload $payload,
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/carts/{$this->cartId}/items";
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
