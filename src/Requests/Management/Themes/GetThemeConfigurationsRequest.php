<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Themes;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a Theme's configurations.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/themes
 */
class GetThemeConfigurationsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['channel_id:in' => '1']
     */
    public function __construct(
        protected readonly string $uuid,
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/themes/{$this->uuid}/configurations";
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
