<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Checkouts;

use RobMellett\BigcommerceHttp\Data\Management\Checkouts\Checkout;
use RobMellett\BigcommerceHttp\Data\Management\Checkouts\UpdateCheckoutPayload;
use RobMellett\BigcommerceHttp\Data\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update a Checkout's customer message.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/checkouts
 */
class UpdateManagementCheckoutRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  array<string, mixed>|UpdateCheckoutPayload  $payload  e.g. ['customer_message' => 'Please leave at the door']
     */
    public function __construct(
        protected readonly string $checkoutId,
        protected readonly array|UpdateCheckoutPayload $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/checkouts/{$this->checkoutId}";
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
