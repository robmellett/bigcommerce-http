<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Payments;

use RobMellett\BigcommerceHttp\Data\Management\Payments\CreatePaymentAccessTokenPayload;
use RobMellett\BigcommerceHttp\Data\Management\Payments\PaymentAccessToken;
use RobMellett\BigcommerceHttp\Data\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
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
     * @param  array<string, mixed>|CreatePaymentAccessTokenPayload  $payload  e.g. ['order' => ['id' => 100, 'is_recurring' => false]]
     */
    public function __construct(
        protected readonly array|CreatePaymentAccessTokenPayload $payload,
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
        return $this->payload instanceof Payload ? $this->payload->toArray() : $this->payload;
    }

    public function createDtoFromResponse(Response $response): PaymentAccessToken
    {
        return PaymentAccessToken::fromArray($response->json('data'));
    }
}
