<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Themes;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get the custom templates of a Theme version.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/themes
 */
class GetThemeCustomTemplatesRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly string $versionUuid,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/themes/custom-templates/{$this->versionUuid}";
    }
}
