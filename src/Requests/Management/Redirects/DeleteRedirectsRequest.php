<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Redirects;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete Redirects.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/redirects
 */
class DeleteRedirectsRequest extends Request
{
    protected Method $method = Method::DELETE;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['id:in' => '1,2']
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
