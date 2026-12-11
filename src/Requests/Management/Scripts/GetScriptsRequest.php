<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Scripts;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get all Scripts.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/scripts
 */
class GetScriptsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['channel_id:in' => '1']
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/content/scripts';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
