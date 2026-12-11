<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Connectors;

use Saloon\Http\Connector;
use Saloon\Traits\Plugins\AcceptsJson;
use Saloon\Traits\Plugins\AlwaysThrowOnErrors;

/**
 * Connects to the legacy BigCommerce Management API (v2).
 *
 * Some resources (orders, order products and shipments, customer groups,
 * coupons, store information, currencies, shipping zones) are still only
 * available on v2. It uses the same store hash and API account access token
 * as the v3 ManagementApiConnector. Unlike v3, v2 responses are not wrapped
 * in a `data` envelope: `$response->json()` is the resource or list itself.
 *
 * @see https://developer.bigcommerce.com/docs/start/authentication/rest-api
 */
class ManagementApiV2Connector extends Connector
{
    use AcceptsJson;
    use AlwaysThrowOnErrors;

    public function __construct(
        protected readonly string $storeHash,
        protected readonly string $accessToken,
        protected readonly ?string $clientId = null,
    ) {
    }

    public function resolveBaseUrl(): string
    {
        return "https://api.bigcommerce.com/stores/{$this->storeHash}/v2";
    }

    protected function defaultHeaders(): array
    {
        return array_filter([
            'X-Auth-Token' => $this->accessToken,
            'X-Auth-Client' => $this->clientId,
            'Content-Type' => 'application/json',
        ]);
    }
}
