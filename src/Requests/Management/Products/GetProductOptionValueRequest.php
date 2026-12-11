<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Products;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a single Variant Option value.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/catalog/product-variant-options
 */
class GetProductOptionValueRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly int $productId,
        protected readonly int $optionId,
        protected readonly int $valueId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/catalog/products/{$this->productId}/options/{$this->optionId}/values/{$this->valueId}";
    }
}
