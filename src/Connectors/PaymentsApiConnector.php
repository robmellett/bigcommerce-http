<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Connectors;

use Saloon\Http\Connector;
use Saloon\Traits\Plugins\AlwaysThrowOnErrors;

/**
 * Connects to the BigCommerce Payments API, which processes payments for an
 * order on a separate host (payments.bigcommerce.com).
 *
 * It is authenticated with a short-lived payment access token, created per
 * order with CreatePaymentAccessTokenRequest on the Management API, rather
 * than your API account token.
 *
 * @see https://developer.bigcommerce.com/docs/store-operations/payments
 */
class PaymentsApiConnector extends Connector
{
    use AlwaysThrowOnErrors;

    public function __construct(
        protected readonly string $storeHash,
        protected readonly string $paymentAccessToken,
    ) {
    }

    public function resolveBaseUrl(): string
    {
        return "https://payments.bigcommerce.com/stores/{$this->storeHash}";
    }

    protected function defaultHeaders(): array
    {
        return [
            'Accept' => 'application/vnd.bc.v1+json',
            'Content-Type' => 'application/json',
            'Authorization' => "PAT {$this->paymentAccessToken}",
        ];
    }
}
