<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Checkouts;

use RobMellett\BigcommerceHttp\Data\Management\Checkouts\Checkout;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

/**
 * Delete a consignment from a Checkout.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/checkouts
 */
class DeleteManagementCheckoutConsignmentRequest extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        protected readonly string $checkoutId,
        protected readonly string $consignmentId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/checkouts/{$this->checkoutId}/consignments/{$this->consignmentId}";
    }

    public function createDtoFromResponse(Response $response): Checkout
    {
        return Checkout::fromArray($response->json('data'));
    }
}
