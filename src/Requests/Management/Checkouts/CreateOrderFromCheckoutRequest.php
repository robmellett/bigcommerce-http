<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Checkouts;

use Saloon\Enums\Method;
use Saloon\Http\Request;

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
}
