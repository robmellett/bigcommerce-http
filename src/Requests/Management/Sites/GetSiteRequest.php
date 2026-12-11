<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Sites;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a single Site.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/sites
 */
class GetSiteRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['include' => 'urls']
     */
    public function __construct(
        protected readonly int $siteId,
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/sites/{$this->siteId}";
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
