<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Inventory;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Increase or decrease inventory by a relative quantity at one or more
 * locations (a negative `quantity` subtracts). Each item is identified by
 * one of `sku`, `product_id` or `variant_id`, plus a `location_id`. Limited
 * to 2,000 items per request.
 *
 * @see https://docs.bigcommerce.com/developer/api-reference/rest/admin/management/inventory/adjustments/post-relative-adjustment
 */
class CreateRelativeInventoryAdjustmentRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<int, array<string, mixed>>  $items  e.g. [['location_id' => 1, 'sku' => 'RE-130', 'quantity' => -2]]
     */
    public function __construct(
        protected readonly array $items,
        protected readonly ?string $reason = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/inventory/adjustments/relative';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return array_filter([
            'items' => $this->items,
            'reason' => $this->reason,
        ], static fn (mixed $value): bool => $value !== null);
    }
}
