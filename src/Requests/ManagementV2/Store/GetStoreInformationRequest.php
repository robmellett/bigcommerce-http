<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\ManagementV2\Store;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get store information. Returns the store's name, domain, currency,
 * timezone, plan and feature flags.
 *
 * Send through the Management API v2 connector
 * (BigcommerceHttp::managementV2()).
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/store-information
 */
class GetStoreInformationRequest extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/store';
    }
}
