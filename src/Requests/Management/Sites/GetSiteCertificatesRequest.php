<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Sites;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get SSL certificates across all Sites.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/sites
 */
class GetSiteCertificatesRequest extends Request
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
        return '/sites/certificates';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
