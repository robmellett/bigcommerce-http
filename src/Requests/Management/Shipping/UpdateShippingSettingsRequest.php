<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Shipping;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update global shipping settings.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/shipping-v3
 */
class UpdateShippingSettingsRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['checkout' => ['shipping_quotes' => ['enabled' => true]]]
     */
    public function __construct(
        protected readonly array $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/shipping/settings';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
