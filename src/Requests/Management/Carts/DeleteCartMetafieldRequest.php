<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Carts;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete a Cart Metafield.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/carts
 */
class DeleteCartMetafieldRequest extends Request
{
    protected Method $method = Method::DELETE;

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
