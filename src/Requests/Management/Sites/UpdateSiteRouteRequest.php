<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Sites;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update a Site Route.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/sites
 */
class UpdateSiteRouteRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['route' => '/products/{id}']
     */
    public function __construct(
        protected readonly int $siteId,
        protected readonly int $routeId,
        protected readonly array $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/sites/{$this->siteId}/routes/{$this->routeId}";
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
