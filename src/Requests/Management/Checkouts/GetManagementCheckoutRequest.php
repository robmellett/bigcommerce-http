<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Checkouts;

use RobMellett\BigcommerceHttp\Data\Management\Checkouts\Checkout;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

/**
 * Get a Checkout.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/checkouts
 */
class GetManagementCheckoutRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['include' => 'consignments.available_shipping_options']
     */
    public function __construct(
        protected readonly string $checkoutId,
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/checkouts/{$this->checkoutId}";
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
