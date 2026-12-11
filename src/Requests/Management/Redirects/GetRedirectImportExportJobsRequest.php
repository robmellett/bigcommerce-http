<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Redirects;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get Redirect import/export jobs.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/redirects
 */
class GetRedirectImportExportJobsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['limit' => 50]
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/storefront/redirects/imex/jobs';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
