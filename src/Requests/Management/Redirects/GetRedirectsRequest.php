<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Redirects;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get all Redirects.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/redirects
 */
class GetRedirectsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['site_id' => 1000, 'keyword' => 'old']
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/storefront/redirects';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
