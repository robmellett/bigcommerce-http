<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\AbandonedCarts;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get global abandoned cart settings.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/abandoned-carts
 */
class GetAbandonedCartSettingsRequest extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/abandoned-carts/settings';
    }
}
