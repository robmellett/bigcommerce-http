<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Promotions;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get global Promotion settings.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/promotions
 */
class GetPromotionSettingsRequest extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/promotions/settings';
    }
}
