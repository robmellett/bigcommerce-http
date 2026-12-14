<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Storefront\Carts;

use RobMellett\BigcommerceHttp\Data\Payload;
use RobMellett\BigcommerceHttp\Data\Storefront\Carts\Cart;
use RobMellett\BigcommerceHttp\Data\Storefront\Carts\CreateCartPayload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create a Cart.
 *
 * @see https://developer.bigcommerce.com/docs/rest-storefront/carts#create-a-cart
 */
class CreateCartRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>|CreateCartPayload  $payload  e.g. ['lineItems' => [['quantity' => 2, 'productId' => 230]], 'locale' => 'en']
     */
    public function __construct(
        protected readonly array|CreateCartPayload $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/carts';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload instanceof Payload ? $this->payload->toArray() : $this->payload;
    }

    public function createDtoFromResponse(Response $response): Cart
    {
        return Cart::fromArray($response->json());
    }
}
