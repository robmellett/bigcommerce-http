<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Products;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a single Variant.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/catalog/product-variants
 */
class GetProductVariantRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['include_fields' => 'sku,inventory_level']
     */
    public function __construct(
        protected readonly int $productId,
        protected readonly int $variantId,
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/catalog/products/{$this->productId}/variants/{$this->variantId}";
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
