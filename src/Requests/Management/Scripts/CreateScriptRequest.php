<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Scripts;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create a Script.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/scripts
 */
class CreateScriptRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['name' => 'Analytics', 'kind' => 'src', 'src' => 'https://example.com/analytics.js', 'load_method' => 'default', 'location' => 'footer', 'visibility' => 'all_pages', 'consent_category' => 'analytics']
     */
    public function __construct(
        protected readonly array $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/content/scripts';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
