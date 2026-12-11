<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Redirects;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Start a Redirect export job.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/redirects
 */
class CreateRedirectExportJobRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['site_id' => 1000, 'include_dynamic_target_urls' => true]
     */
    public function __construct(
        protected readonly array $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/storefront/redirects/imex/export';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
