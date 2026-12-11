<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Settings;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get available storefront search filters.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/settings
 */
class GetAvailableSearchFiltersRequest extends Request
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
        return '/settings/search/filters/available';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
