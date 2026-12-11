<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Products;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get Variant Metafields.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/catalog/product-variants/metafields
 */
class GetProductVariantMetafieldsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['namespace' => 'Warehouse']
     */
    public function __construct(
        protected readonly int $productId,
        protected readonly int $variantId,
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/catalog/products/{$this->productId}/variants/{$this->variantId}/metafields";
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
