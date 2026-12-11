<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Inventory;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update inventory settings (safety stock, warning level, bin picking
 * number, etc.) for items at a location. Does not change stock levels: use
 * an absolute or relative adjustment for that. Limited to 2,000 items per
 * request.
 *
 * @see https://docs.bigcommerce.com/developer/api-reference/rest/admin/management/inventory/items/put-location-inventory-items
 */
class UpdateLocationInventoryItemsRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  array<int, array<string, mixed>>  $settings  e.g. [['identity' => ['sku' => 'RE-130'], 'safety_stock' => 1, 'warning_level' => 5, 'bin_picking_number' => 'A1']]
     */
    public function __construct(
        protected readonly int $locationId,
        protected readonly array $settings,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/inventory/locations/{$this->locationId}/items";
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return ['settings' => $this->settings];
    }
}
