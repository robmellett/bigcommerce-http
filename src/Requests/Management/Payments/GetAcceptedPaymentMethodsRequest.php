<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Payments;

use RobMellett\BigcommerceHttp\Data\Management\Payments\AcceptedPaymentMethod;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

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

    /**
     * @return list<AcceptedPaymentMethod>
     */
    public function createDtoFromResponse(Response $response): array
    {
        return array_values(array_map(AcceptedPaymentMethod::fromArray(...), $response->json('data') ?? []));
    }
}
