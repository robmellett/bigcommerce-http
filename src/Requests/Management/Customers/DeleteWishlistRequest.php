<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Customers;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete a Wishlist.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/wishlists
 */
class DeleteWishlistRequest extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        protected readonly int $wishlistId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/wishlists/{$this->wishlistId}";
    }
}
