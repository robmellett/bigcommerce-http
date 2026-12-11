<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Payments;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Process a payment for an Order. Requires a payment access token from
 * CreatePaymentAccessTokenRequest.
 *
 * Send through the Payments API connector (BigcommerceHttp::payments()).
 *
 * @see https://developer.bigcommerce.com/docs/rest-payments/processing
 */
class ProcessPaymentRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['payment' => ['instrument' => ['type' => 'stored_card', 'token' => 'abc'], 'payment_method_id' => 'stripe.card']]
     */
    public function __construct(
        protected readonly array $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/payments';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
