<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Carts;

use RobMellett\BigcommerceHttp\Data\Management\Carts\CartRedirectUrls;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create redirect URLs for a Cart. Returns `cart_url`, `checkout_url` and
 * `embedded_checkout_url` for sending the shopper to the hosted cart or
 * checkout.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/carts
 */
class CreateCartRedirectUrlsRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['query_params' => ['utm_source' => 'app']]
     */
    public function __construct(
        protected readonly string $cartId,
        protected readonly array $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/carts/{$this->cartId}/redirect_urls";
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }

    public function createDtoFromResponse(Response $response): CartRedirectUrls
    {
        return CartRedirectUrls::fromArray($response->json('data'));
    }
}
