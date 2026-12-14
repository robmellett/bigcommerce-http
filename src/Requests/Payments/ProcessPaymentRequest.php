<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Payments;

use RobMellett\BigcommerceHttp\Data\Management\Payments\Payment;
use RobMellett\BigcommerceHttp\Data\Management\Payments\ProcessPaymentPayload;
use RobMellett\BigcommerceHttp\Data\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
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
     * @param  array<string, mixed>|ProcessPaymentPayload  $payload  e.g. ['payment' => ['instrument' => ['type' => 'stored_card', 'token' => 'abc'], 'payment_method_id' => 'stripe.card']]
     */
    public function __construct(
        protected readonly array|ProcessPaymentPayload $payload,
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
        return $this->payload instanceof Payload ? $this->payload->toArray() : $this->payload;
    }

    public function createDtoFromResponse(Response $response): Payment
    {
        return Payment::fromArray($response->json('data'));
    }
}
