<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Storefront\Checkouts;

use RobMellett\BigcommerceHttp\Data\Storefront\Checkouts\Checkout;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

/**
 * Apply all available store credit to a Checkout (up to the order value).
 *
 * @see https://developer.bigcommerce.com/docs/rest-storefront/checkouts/checkout-store-credit#add-store-credit
 */
class AddCheckoutStoreCreditRequest extends Request
{
    protected Method $method = Method::POST;

    public function __construct(
        protected readonly string $checkoutId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/checkouts/{$this->checkoutId}/store-credit";
    }

    public function createDtoFromResponse(Response $response): Checkout
    {
        return Checkout::fromResponseBody($response->json());
    }
}
