<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\ManagementV2\Currencies;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get all Currencies.
 *
 * Send through the Management API v2 connector
 * (BigcommerceHttp::managementV2()).
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/currencies
 */
class GetCurrenciesRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['limit' => 50]
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/currencies';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
