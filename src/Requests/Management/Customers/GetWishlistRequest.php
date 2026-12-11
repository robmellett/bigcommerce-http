<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Customers;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a single Wishlist.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/wishlists
 */
class GetWishlistRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly int $wishlistId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/wishlists/{$this->wishlistId}";
    }
}
