<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Brands;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a single Brand.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/catalog/brands
 */
class GetBrandRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['include_fields' => 'name,image_url']
     */
    public function __construct(
        protected readonly int $brandId,
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/catalog/brands/{$this->brandId}";
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
