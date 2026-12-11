<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Inventory;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete one or more inventory Locations by ID.
 *
 * @see https://docs.bigcommerce.com/developer/api-reference/rest/admin/management/inventory/locations/delete-locations
 */
class DeleteLocationsRequest extends Request
{
    protected Method $method = Method::DELETE;

    /**
     * @param  array<int, int>  $locationIds  e.g. [2, 3]
     */
    public function __construct(
        protected readonly array $locationIds,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/inventory/locations';
    }

    protected function defaultQuery(): array
    {
        return ['location_id:in' => implode(',', $this->locationIds)];
    }
}
