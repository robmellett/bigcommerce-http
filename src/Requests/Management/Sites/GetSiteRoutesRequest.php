<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Sites;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a Site's Routes.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/sites
 */
class GetSiteRoutesRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['type' => 'product']
     */
    public function __construct(
        protected readonly int $siteId,
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/sites/{$this->siteId}/routes";
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
