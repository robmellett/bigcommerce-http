<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Checkouts;

use RobMellett\BigcommerceHttp\Data\Management\Checkouts\Checkout;
use RobMellett\BigcommerceHttp\Data\Management\Checkouts\CheckoutAddressPayload;
use RobMellett\BigcommerceHttp\Data\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update a Checkout's billing address.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/checkouts
 */
class UpdateManagementCheckoutBillingAddressRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  array<string, mixed>|CheckoutAddressPayload  $payload  e.g. ['postal_code' => '3001']
     */
    public function __construct(
        protected readonly string $checkoutId,
        protected readonly string $addressId,
        protected readonly array|CheckoutAddressPayload $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/checkouts/{$this->checkoutId}/billing-address/{$this->addressId}";
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload instanceof Payload ? $this->payload->toArray() : $this->payload;
    }

    public function createDtoFromResponse(Response $response): Checkout
    {
        return Checkout::fromArray($response->json('data'));
    }
}
