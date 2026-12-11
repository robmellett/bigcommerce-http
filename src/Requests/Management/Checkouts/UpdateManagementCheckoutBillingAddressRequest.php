<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Checkouts;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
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
     * @param  array<string, mixed>  $payload  e.g. ['postal_code' => '3001']
     */
    public function __construct(
        protected readonly string $checkoutId,
        protected readonly string $addressId,
        protected readonly array $payload,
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
        return $this->payload;
    }
}
