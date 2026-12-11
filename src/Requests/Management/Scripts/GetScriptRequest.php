<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Scripts;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a single Script.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/scripts
 */
class GetScriptRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly string $uuid,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/content/scripts/{$this->uuid}";
    }
}
