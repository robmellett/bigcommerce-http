<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Inventory;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * List inventory Locations. Optional filter parameters can be passed in.
 *
 * @see https://docs.bigcommerce.com/developer/api-reference/rest/admin/management/inventory/locations/get-locations
 */
class GetLocationsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['location_id:in' => '1,2', 'is_active' => true, 'type_id:in' => 'PHYSICAL']
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/inventory/locations';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
