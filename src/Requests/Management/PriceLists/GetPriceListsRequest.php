<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\PriceLists;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get all Price Lists.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/price-lists
 */
class GetPriceListsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['name:like' => 'Wholesale']
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/pricelists';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
