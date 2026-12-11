<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Inventory;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * List inventory for items at a single location.
 *
 * @see https://docs.bigcommerce.com/developer/api-reference/rest/admin/management/inventory/items/get-location-inventory-items
 */
class GetLocationInventoryItemsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['sku:in' => 'RE-130,RE-131', 'product_id:in' => '120', 'limit' => 250]
     */
    public function __construct(
        protected readonly int $locationId,
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/inventory/locations/{$this->locationId}/items";
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
