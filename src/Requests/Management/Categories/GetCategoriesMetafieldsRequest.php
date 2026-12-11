<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Categories;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get metafields across all Categories.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/catalog/categories
 */
class GetCategoriesMetafieldsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['namespace' => 'Warehouse']
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/catalog/categories/metafields';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
