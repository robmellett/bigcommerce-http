<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Pages;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get all Pages.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/pages
 */
class GetPagesRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['channel_id' => 1, 'is_visible' => true]
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/content/pages';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
