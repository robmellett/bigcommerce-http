<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\PriceLists;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create or update records in a Price List.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/price-lists
 */
class UpsertPriceListRecordsRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  array<int, array<string, mixed>>  $data  e.g. [['variant_id' => 456, 'currency' => 'aud', 'price' => 17.5, 'sale_price' => 15]]
     */
    public function __construct(
        protected readonly int $priceListId,
        protected readonly array $data,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/pricelists/{$this->priceListId}/records";
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function defaultBody(): array
    {
        return $this->data;
    }
}
