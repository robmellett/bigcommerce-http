<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\PriceLists;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete a Variant's record in a Price List for one currency.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/price-lists
 */
class DeletePriceListRecordRequest extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        protected readonly int $priceListId,
        protected readonly int $variantId,
        protected readonly string $currencyCode,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/pricelists/{$this->priceListId}/records/{$this->variantId}/{$this->currencyCode}";
    }
}
