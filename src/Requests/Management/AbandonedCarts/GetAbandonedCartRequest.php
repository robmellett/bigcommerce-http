<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\AbandonedCarts;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get an abandoned cart by its recovery token. The token comes from the
 * abandoned cart recovery link (`t` parameter).
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/abandoned-carts
 */
class GetAbandonedCartRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly string $token,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/abandoned-carts/{$this->token}";
    }
}
