<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Categories;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete a Category Metafield.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/catalog/categories
 */
class DeleteCategoryMetafieldRequest extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        protected readonly int $categoryId,
        protected readonly int $metafieldId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/catalog/categories/{$this->categoryId}/metafields/{$this->metafieldId}";
    }
}
