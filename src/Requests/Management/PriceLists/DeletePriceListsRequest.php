<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\PriceLists;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete Price Lists matching the given filters.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/price-lists
 */
class DeletePriceListsRequest extends Request
{
    protected Method $method = Method::DELETE;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['id:in' => '3,4']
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
