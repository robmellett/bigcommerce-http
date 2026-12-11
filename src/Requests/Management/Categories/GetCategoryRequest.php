<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Categories;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a single Category.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/catalog/categories
 */
class GetCategoryRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['include_fields' => 'name,parent_id']
     */
    public function __construct(
        protected readonly int $categoryId,
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/catalog/categories/{$this->categoryId}";
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
