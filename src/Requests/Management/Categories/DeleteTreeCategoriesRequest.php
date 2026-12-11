<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Categories;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete categories in Category Trees.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/catalog/category-trees
 */
class DeleteTreeCategoriesRequest extends Request
{
    protected Method $method = Method::DELETE;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['category_id:in' => '18,19']
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/catalog/trees/categories';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
