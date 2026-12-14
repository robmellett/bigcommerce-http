<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Checkouts;

use RobMellett\BigcommerceHttp\Data\Management\Checkouts\Checkout;
use RobMellett\BigcommerceHttp\Data\Management\Checkouts\UpdateConsignmentPayload;
use RobMellett\BigcommerceHttp\Data\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update a consignment, for example to select a shipping option.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/checkouts
 */
class UpdateManagementCheckoutConsignmentRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  array<string, mixed>|UpdateConsignmentPayload  $payload  e.g. ['shipping_option_id' => 'abc123']
     * @param  array<string, mixed>|null  $queryParams  e.g. ['include' => 'consignments.available_shipping_options']
     */
    public function __construct(
        protected readonly string $checkoutId,
        protected readonly string $consignmentId,
        protected readonly array|UpdateConsignmentPayload $payload,
        protected readonly ?array $queryParams = null,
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
        return $this->queryParams ?? [];
    }

    public function createDtoFromResponse(Response $response): Checkout
    {
        return Checkout::fromArray($response->json('data'));
    }
}
