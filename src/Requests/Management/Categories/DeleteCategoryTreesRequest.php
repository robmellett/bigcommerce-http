<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Categories;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete Category Trees.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/catalog/category-trees
 */
class DeleteCategoryTreesRequest extends Request
{
    protected Method $method = Method::DELETE;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['id:in' => '2,3']
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/catalog/trees';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
