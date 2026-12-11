<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Store;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a Store Metafield.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/store-information
 */
class GetStoreMetafieldRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly int $metafieldId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/store/metafields/{$this->metafieldId}";
    }
}
