<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\PriceLists;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Set a Variant's price in a Price List for one currency.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/price-lists
 */
class SetPriceListRecordRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['price' => 17.5, 'sale_price' => 15]
     */
    public function __construct(
        protected readonly int $priceListId,
        protected readonly int $variantId,
        protected readonly string $currencyCode,
        protected readonly array $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/pricelists/{$this->priceListId}/records/{$this->variantId}/{$this->currencyCode}";
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
