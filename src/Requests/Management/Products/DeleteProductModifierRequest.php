<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Products;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete a Modifier.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/catalog/product-modifiers
 */
class DeleteProductModifierRequest extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        protected readonly int $productId,
        protected readonly int $modifierId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/catalog/products/{$this->productId}/modifiers/{$this->modifierId}";
    }
}
