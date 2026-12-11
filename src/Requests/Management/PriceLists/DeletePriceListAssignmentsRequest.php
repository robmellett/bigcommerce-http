<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\PriceLists;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete Price List assignments matching the given filters.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/price-lists
 */
class DeletePriceListAssignmentsRequest extends Request
{
    protected Method $method = Method::DELETE;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['price_list_id' => 3, 'customer_group_id' => 2]
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/pricelists/assignments';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
