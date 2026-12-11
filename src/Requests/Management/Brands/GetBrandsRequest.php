<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Brands;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get all Brands.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/catalog/brands
 */
class GetBrandsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['name:like' => 'Sm', 'limit' => 250]
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/catalog/brands';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
