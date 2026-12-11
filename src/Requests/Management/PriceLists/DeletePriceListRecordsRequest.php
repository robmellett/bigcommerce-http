<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\PriceLists;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete records from a Price List matching the given filters.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/price-lists
 */
class DeletePriceListRecordsRequest extends Request
{
    protected Method $method = Method::DELETE;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['variant_id:in' => '456,457']
     */
    public function __construct(
        protected readonly int $priceListId,
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/pricelists/{$this->priceListId}/records";
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
