<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Redirects;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Stream the events of a Redirect import job.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/redirects
 */
class GetRedirectImportEventsRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly string $uuid,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/storefront/redirects/imex/import/{$this->uuid}/events";
    }
}
