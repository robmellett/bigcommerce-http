<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Payments;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create a payment access token for an Order.
 *
 * @see https://developer.bigcommerce.com/docs/store-operations/payments
 */
class CreatePaymentAccessTokenRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['order' => ['id' => 100, 'is_recurring' => false]]
     */
    public function __construct(
        protected readonly array $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/payments/access_tokens';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
