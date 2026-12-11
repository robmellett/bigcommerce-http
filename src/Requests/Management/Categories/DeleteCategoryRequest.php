<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Categories;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete a Category.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/catalog/categories
 */
class DeleteCategoryRequest extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        protected readonly int $categoryId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/catalog/categories/{$this->categoryId}";
    }
}
