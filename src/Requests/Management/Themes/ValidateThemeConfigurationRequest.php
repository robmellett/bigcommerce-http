<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Themes;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Validate a Theme configuration.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/themes
 */
class ValidateThemeConfigurationRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['variation_id' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', 'settings' => ['color-primary' => '#000000']]
     */
    public function __construct(
        protected readonly string $uuid,
        protected readonly array $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/themes/{$this->uuid}/configurations/validate";
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
