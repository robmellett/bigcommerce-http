<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Redirects;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Stream the events of a Redirect export job.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/redirects
 */
class GetRedirectExportEventsRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly string $uuid,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/storefront/redirects/imex/export/{$this->uuid}/events";
    }
}
