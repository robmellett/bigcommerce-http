<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Categories;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get all categories across Category Trees.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/catalog/category-trees
 */
class GetTreeCategoriesRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['tree_id:in' => '1', 'limit' => 250]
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
