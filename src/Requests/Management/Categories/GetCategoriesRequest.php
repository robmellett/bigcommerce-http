<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Categories;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get all Categories.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/catalog/categories
 */
class GetCategoriesRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['parent_id' => 0, 'is_visible' => true, 'limit' => 250]
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/catalog/categories';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
