<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Products;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get all Variants across the catalog.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/catalog/variants-batch
 */
class GetVariantsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['sku:in' => 'SM-13-RED,SM-13-BLUE', 'limit' => 250]
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/catalog/variants';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
