<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Tax;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get tax settings.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/tax
 */
class GetTaxSettingsRequest extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/tax/settings';
    }
}
