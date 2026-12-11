<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Scripts;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update a Script.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/scripts
 */
class UpdateScriptRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['enabled' => false]
     */
    public function __construct(
        protected readonly string $uuid,
        protected readonly array $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/content/scripts/{$this->uuid}";
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
