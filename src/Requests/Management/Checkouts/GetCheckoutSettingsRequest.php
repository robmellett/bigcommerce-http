<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Checkouts;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get global checkout settings.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/checkouts
 */
class GetCheckoutSettingsRequest extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/checkouts/settings';
    }
}
