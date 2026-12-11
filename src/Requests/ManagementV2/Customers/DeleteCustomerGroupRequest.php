<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\ManagementV2\Customers;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete a Customer Group.
 *
 * Send through the Management API v2 connector
 * (BigcommerceHttp::managementV2()).
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/customers-v2/customer-groups
 */
class DeleteCustomerGroupRequest extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        protected readonly int $groupId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/customer_groups/{$this->groupId}";
    }
}
