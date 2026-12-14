<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Storefront\Carts;

use RobMellett\BigcommerceHttp\Data\Storefront\Carts\Cart;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

/**
 * Get a Cart.
 *
 * @see https://developer.bigcommerce.com/docs/rest-storefront/carts#get-a-cart
 */
class GetCartRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<int, string>|null  $include  e.g. ['lineItems.physicalItems.options']
     */
    public function __construct(
        protected readonly ?array $include = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/carts';
    }

    protected function defaultQuery(): array
    {
        return array_filter([
            'include' => $this->include !== null ? implode(',', $this->include) : null,
        ]);
    }

    /**
     * The Storefront API returns the session's carts as a list, which holds at most one cart.
     */
    public function createDtoFromResponse(Response $response): ?Cart
    {
        $carts = $response->json();

        return isset($carts[0]) ? Cart::fromArray($carts[0]) : null;
    }
}
