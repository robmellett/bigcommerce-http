<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Scripts;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete a Script.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/scripts
 */
class DeleteScriptRequest extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        protected readonly string $uuid,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/content/scripts/{$this->uuid}";
    }
}
