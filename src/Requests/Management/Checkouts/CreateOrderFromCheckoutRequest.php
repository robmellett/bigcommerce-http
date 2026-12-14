<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Checkouts;

use RobMellett\BigcommerceHttp\Data\Management\Checkouts\CreatedOrder;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

/**
 * Create an order from a Checkout. Returns the new order ID, which can then
 * be paid with the Payments API.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/checkouts
 */
class CreateOrderFromCheckoutRequest extends Request
{
    protected Method $method = Method::POST;

    public function __construct(
        protected readonly string $checkoutId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/checkouts/{$this->checkoutId}/orders";
    }

    public function createDtoFromResponse(Response $response): CreatedOrder
    {
        return CreatedOrder::fromArray($response->json('data'));
    }
}
