<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\PriceLists;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get all records in a Price List.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/price-lists
 */
class GetPriceListRecordsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['currency' => 'aud', 'sku:in' => 'SM-13-RED']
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
