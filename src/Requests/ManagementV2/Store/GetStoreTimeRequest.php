<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\ManagementV2\Store;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get the store's current system time.
 *
 * Send through the Management API v2 connector
 * (BigcommerceHttp::managementV2()).
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/store-information
 */
class GetStoreTimeRequest extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/time';
    }
}
