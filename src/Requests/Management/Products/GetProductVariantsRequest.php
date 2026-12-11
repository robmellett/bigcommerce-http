<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Products;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get all Variants for a Product.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/catalog/product-variants
 */
class GetProductVariantsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['include_fields' => 'sku,price,inventory_level', 'limit' => 250]
     */
    public function __construct(
        protected readonly int $productId,
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/catalog/products/{$this->productId}/variants";
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
