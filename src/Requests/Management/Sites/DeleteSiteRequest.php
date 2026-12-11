<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Sites;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete a Site.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/sites
 */
class DeleteSiteRequest extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        protected readonly int $siteId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/sites/{$this->siteId}";
    }
}
