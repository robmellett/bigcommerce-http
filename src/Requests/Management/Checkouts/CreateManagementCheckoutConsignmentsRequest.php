<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Checkouts;

use RobMellett\BigcommerceHttp\Data\Management\Checkouts\Checkout;
use RobMellett\BigcommerceHttp\Data\Management\Checkouts\CreateConsignmentPayload;
use RobMellett\BigcommerceHttp\Data\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Add consignments (shipping addresses and line items) to a Checkout.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/checkouts
 */
class CreateManagementCheckoutConsignmentsRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<int, array<string, mixed>|CreateConsignmentPayload>  $data  a list of consignments, as arrays or CreateConsignmentPayload objects, e.g. [['address' => ['country_code' => 'AU', 'postal_code' => '3000'], 'line_items' => [['item_id' => 'a1b2c3', 'quantity' => 1]]]]
     * @param  array<string, mixed>|null  $queryParams  e.g. ['include' => 'consignments.available_shipping_options']
     */
    public function __construct(
        protected readonly string $checkoutId,
        protected readonly array $data,
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/checkouts/{$this->checkoutId}/consignments";
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function defaultBody(): array
    {
        return array_map(
            fn (array|CreateConsignmentPayload $consignment): array => $consignment instanceof Payload ? $consignment->toArray() : $consignment,
            $this->data,
        );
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
