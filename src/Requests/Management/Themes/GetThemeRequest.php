<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Themes;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a single Theme.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/themes
 */
class GetThemeRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly string $uuid,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/themes/{$this->uuid}";
    }
}
