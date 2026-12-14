<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Storefront\Carts;

use RobMellett\BigcommerceHttp\Data\Payload;
use RobMellett\BigcommerceHttp\Data\Storefront\Carts\Cart;
use RobMellett\BigcommerceHttp\Data\Storefront\Carts\UpdateCartLineItemPayload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update a Cart line item's quantity or options.
 *
 * @see https://developer.bigcommerce.com/docs/rest-storefront/carts/cart-items#update-cart-line-item
 */
class UpdateCartLineItemRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  array<string, mixed>|UpdateCartLineItemPayload  $payload  e.g. ['lineItem' => ['productId' => 229, 'variantId' => 191, 'quantity' => 10], 'version' => 1]
     * @param  array<int, string>|null  $include
     */
    public function __construct(
        protected readonly string $cartId,
        protected readonly string $itemId,
        protected readonly array|UpdateCartLineItemPayload $payload,
        protected readonly ?array $include = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/carts/{$this->cartId}/items/{$this->itemId}";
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
        return array_filter([
            'include' => $this->include !== null ? implode(',', $this->include) : null,
        ]);
    }

    public function createDtoFromResponse(Response $response): Cart
    {
        return Cart::fromArray($response->json());
    }
}
