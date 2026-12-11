<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Inventory;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * List metafields on a Location. Optional filter parameters can be passed
 * in.
 *
 * @see https://docs.bigcommerce.com/developer/api-reference/rest/admin/management/inventory/locations/metafields/get-location-metafields
 */
class GetLocationMetafieldsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['namespace' => 'Warehouse', 'limit' => 50]
     */
    public function __construct(
        protected readonly int $locationId,
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/inventory/locations/{$this->locationId}/metafields";
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
