<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Checkouts;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update global checkout settings.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/checkouts
 */
class UpdateCheckoutSettingsRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['custom_checkout_script_url' => 'https://example.com/checkout.js']
     */
    public function __construct(
        protected readonly array $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/checkouts/settings';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
