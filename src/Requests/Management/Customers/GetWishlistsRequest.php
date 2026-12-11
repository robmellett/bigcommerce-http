<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Customers;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get all Wishlists.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/wishlists
 */
class GetWishlistsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['customer_id' => 11]
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/wishlists';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
