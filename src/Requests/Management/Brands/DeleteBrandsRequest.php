<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Brands;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete Brands matching the given filters.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/catalog/brands
 */
class DeleteBrandsRequest extends Request
{
    protected Method $method = Method::DELETE;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['id:in' => '35,36']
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
