<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\PriceLists;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get Price List assignments.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/price-lists
 */
class GetPriceListAssignmentsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['price_list_id' => 3]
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
