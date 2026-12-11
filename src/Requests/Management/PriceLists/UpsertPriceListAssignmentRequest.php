<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\PriceLists;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create or replace a Price List assignment.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/price-lists
 */
class UpsertPriceListAssignmentRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['customer_group_id' => 2, 'channel_id' => 1]
     */
    public function __construct(
        protected readonly int $priceListId,
        protected readonly array $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/pricelists/{$this->priceListId}/assignments";
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
