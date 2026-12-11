<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Products;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get all values of a Modifier.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/catalog/product-modifiers
 */
class GetProductModifierValuesRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['limit' => 50]
     */
    public function __construct(
        protected readonly int $productId,
        protected readonly int $modifierId,
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/catalog/products/{$this->productId}/modifiers/{$this->modifierId}/values";
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
