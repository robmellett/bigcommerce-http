<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Inventory;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * List inventory for items across all locations. Each item is returned with
 * its identity (SKU, product, variant) and per-location stock
 * (`available_to_sell`, `total_inventory_onhand`) and settings.
 *
 * @see https://docs.bigcommerce.com/developer/api-reference/rest/admin/management/inventory/items/get-inventory-items
 */
class GetInventoryItemsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['sku' => 'RE-130,RE-131', 'location_id' => '1,2', 'limit' => 250]
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/inventory/items';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
