<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\PriceLists;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete a Price List.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/price-lists
 */
class DeletePriceListRequest extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        protected readonly int $priceListId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/pricelists/{$this->priceListId}";
    }
}
