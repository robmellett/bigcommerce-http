<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\PriceLists;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a Variant's records in a Price List, across currencies.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/price-lists
 */
class GetPriceListRecordsByVariantRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['limit' => 50]
     */
    public function __construct(
        protected readonly int $priceListId,
        protected readonly int $variantId,
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/pricelists/{$this->priceListId}/records/{$this->variantId}";
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
