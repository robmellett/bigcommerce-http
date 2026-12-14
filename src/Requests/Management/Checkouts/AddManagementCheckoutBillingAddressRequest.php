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
 * Add a billing address to a Checkout.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/checkouts
 */
class AddManagementCheckoutBillingAddressRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>|CheckoutAddressPayload  $payload  e.g. ['first_name' => 'Jane', 'last_name' => 'Doe', 'email' => 'jane@example.com', 'address1' => '1 Example St', 'city' => 'Melbourne', 'country_code' => 'AU', 'postal_code' => '3000']
     */
    public function __construct(
        protected readonly string $checkoutId,
        protected readonly array|CheckoutAddressPayload $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/checkouts/{$this->checkoutId}/billing-address";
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
