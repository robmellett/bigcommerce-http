<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Settings;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get all web analytics providers.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/settings
 */
class GetAnalyticsProvidersRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['channel_id' => 1]
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/settings/analytics';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
