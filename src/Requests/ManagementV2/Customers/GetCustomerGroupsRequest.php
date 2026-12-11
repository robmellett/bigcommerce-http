<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\ManagementV2\Customers;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get all Customer Groups.
 *
 * Send through the Management API v2 connector
 * (BigcommerceHttp::managementV2()).
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/customers-v2/customer-groups
 */
class GetCustomerGroupsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['is_default' => false]
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/customer_groups';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
