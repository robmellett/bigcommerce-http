<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Inventory;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Set inventory to an absolute quantity at one or more locations, overriding
 * the current count. Each item is identified by one of `sku`, `product_id`
 * or `variant_id`, plus a `location_id`.
 *
 * @see https://docs.bigcommerce.com/developer/api-reference/rest/admin/management/inventory/adjustments/put-absolute-adjustment
 */
class CreateAbsoluteInventoryAdjustmentRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  array<int, array<string, mixed>>  $items  e.g. [['location_id' => 1, 'sku' => 'RE-130', 'quantity' => 10]]
     */
    public function __construct(
        protected readonly array $items,
        protected readonly ?string $reason = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/inventory/adjustments/absolute';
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
