<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\PriceLists;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update a Price List.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/price-lists
 */
class UpdatePriceListRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['name' => 'Wholesale (AU)', 'active' => false]
     */
    public function __construct(
        protected readonly int $priceListId,
        protected readonly array $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/pricelists/{$this->priceListId}";
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
