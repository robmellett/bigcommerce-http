<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Carts;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete a Cart.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/carts
 */
class DeleteManagementCartRequest extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        protected readonly string $cartId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/carts/{$this->cartId}";
    }
}
