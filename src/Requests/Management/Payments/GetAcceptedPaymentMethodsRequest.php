<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Payments;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get the payment methods accepted for an Order or Checkout.
 *
 * @see https://developer.bigcommerce.com/docs/store-operations/payments
 */
class GetAcceptedPaymentMethodsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['order_id' => 100]
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/payments/methods';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
