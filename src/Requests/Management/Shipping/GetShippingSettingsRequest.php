<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Shipping;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get global shipping settings.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/shipping-v3
 */
class GetShippingSettingsRequest extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/shipping/settings';
    }
}
