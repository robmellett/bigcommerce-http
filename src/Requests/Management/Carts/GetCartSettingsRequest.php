<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Carts;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get global cart settings.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/carts
 */
class GetCartSettingsRequest extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/carts/settings';
    }
}
