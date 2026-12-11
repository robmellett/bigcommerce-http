<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Inventory;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a single Location Metafield.
 *
 * @see https://docs.bigcommerce.com/developer/api-reference/rest/admin/management/inventory/locations/metafields/get-location-metafield
 */
class GetLocationMetafieldRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly int $locationId,
        protected readonly int $metafieldId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/inventory/locations/{$this->locationId}/metafields/{$this->metafieldId}";
    }
}
