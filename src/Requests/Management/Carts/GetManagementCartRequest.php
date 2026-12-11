<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Carts;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a Cart.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/carts
 */
class GetManagementCartRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['include' => 'line_items.physical_items.options']
     */
    public function __construct(
        protected readonly string $cartId,
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/carts/{$this->cartId}";
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
