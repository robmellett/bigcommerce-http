<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Categories;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get the categories of a Category Tree, as a nested tree.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/catalog/category-trees
 */
class GetCategoryTreeCategoriesRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['depth' => 2]
     */
    public function __construct(
        protected readonly int $treeId,
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/catalog/trees/{$this->treeId}/categories";
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
