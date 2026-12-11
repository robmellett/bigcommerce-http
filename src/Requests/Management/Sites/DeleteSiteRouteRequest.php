<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Sites;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete a Site Route.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/sites
 */
class DeleteSiteRouteRequest extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        protected readonly int $siteId,
        protected readonly int $routeId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/sites/{$this->siteId}/routes/{$this->routeId}";
    }
}
