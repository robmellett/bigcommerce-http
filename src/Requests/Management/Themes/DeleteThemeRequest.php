<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Themes;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete a Theme.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/themes
 */
class DeleteThemeRequest extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        protected readonly string $uuid,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/themes/{$this->uuid}";
    }
}
