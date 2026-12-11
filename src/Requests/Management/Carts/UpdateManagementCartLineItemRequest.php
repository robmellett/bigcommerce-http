<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Carts;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update a line item in a Cart.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/carts
 */
class UpdateManagementCartLineItemRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['line_item' => ['product_id' => 124, 'quantity' => 3]]
     * @param  array<string, mixed>|null  $queryParams  e.g. ['include' => 'redirect_urls']
     */
    public function __construct(
        protected readonly string $cartId,
        protected readonly string $itemId,
        protected readonly array $payload,
        protected readonly ?array $queryParams = null,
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

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
