<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Carts;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete a line item from a Cart.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/carts
 */
class DeleteManagementCartLineItemRequest extends Request
{
    protected Method $method = Method::DELETE;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['include' => 'redirect_urls']
     */
    public function __construct(
        protected readonly string $cartId,
        protected readonly string $itemId,
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/carts/{$this->cartId}/items/{$this->itemId}";
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
