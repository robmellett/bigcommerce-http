<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Carts;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a Cart Metafield.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/carts
 */
class GetCartMetafieldRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly string $cartId,
        protected readonly int $metafieldId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/carts/{$this->cartId}/metafields/{$this->metafieldId}";
    }
}
