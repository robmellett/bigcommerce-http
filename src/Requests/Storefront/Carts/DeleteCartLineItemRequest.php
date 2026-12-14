<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Storefront\Carts;

use RobMellett\BigcommerceHttp\Data\Storefront\Carts\Cart;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Delete a Cart line item. Removing the last line item deletes the Cart.
 *
 * @see https://developer.bigcommerce.com/docs/rest-storefront/carts/cart-items#delete-cart-line-item
 */
class DeleteCartLineItemRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::DELETE;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['version' => 1]
     */
    public function __construct(
        protected readonly string $cartId,
        protected readonly string $itemId,
        protected readonly array $payload = [],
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
        return $this->payload;
    }

    public function createDtoFromResponse(Response $response): ?Cart
    {
        $data = $response->json();

        return $data !== [] ? Cart::fromArray($data) : null;
    }
}
