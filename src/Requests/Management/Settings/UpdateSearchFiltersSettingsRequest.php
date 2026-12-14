<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Settings;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update enabled storefront search filter settings.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/settings
 */
class UpdateSearchFiltersSettingsRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  array<int, array<string, mixed>>  $payload  e.g. [['id' => 'price', 'display_name' => 'Price', 'type' => 'price']]
     * @param  array<string, mixed>|null  $queryParams  e.g. ['channel_id' => 1]
     */
    public function __construct(
        protected readonly array $payload,
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/settings/search/filters';
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
