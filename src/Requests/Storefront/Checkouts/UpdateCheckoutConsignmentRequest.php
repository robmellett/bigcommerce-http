<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Storefront\Checkouts;

use RobMellett\BigcommerceHttp\Data\Payload;
use RobMellett\BigcommerceHttp\Data\Storefront\Checkouts\Checkout;
use RobMellett\BigcommerceHttp\Data\Storefront\Checkouts\UpdateConsignmentPayload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update a Consignment's address/line items, or select a shipping or pickup
 * option via `shippingOptionId`/`pickupOptionId`.
 *
 * @see https://developer.bigcommerce.com/docs/rest-storefront/checkouts/checkout-consignments#update-a-consignment
 */
class UpdateCheckoutConsignmentRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  array<string, mixed>|UpdateConsignmentPayload  $payload  e.g. ['shippingOptionId' => '...', 'lineItems' => [...]]
     * @param  array<int, string>|null  $include
     */
    public function __construct(
        protected readonly string $checkoutId,
        protected readonly string $consignmentId,
        protected readonly array|UpdateConsignmentPayload $payload,
        protected readonly ?array $include = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/checkouts/{$this->checkoutId}/consignments/{$this->consignmentId}";
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload instanceof Payload ? $this->payload->toArray() : $this->payload;
    }

    protected function defaultQuery(): array
    {
        return array_filter([
            'include' => $this->include !== null ? implode(',', $this->include) : null,
        ]);
    }

    public function createDtoFromResponse(Response $response): Checkout
    {
        return Checkout::fromResponseBody($response->json());
    }
}
