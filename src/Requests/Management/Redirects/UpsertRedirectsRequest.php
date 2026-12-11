<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Redirects;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create or update Redirects. An existing redirect with the same `from_path`
 * and `site_id` is overwritten.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/redirects
 */
class UpsertRedirectsRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  array<int, array<string, mixed>>  $data  e.g. [['from_path' => '/old-page', 'site_id' => 1000, 'to' => ['type' => 'url', 'url' => 'https://example.com/new-page']]]
     */
    public function __construct(
        protected readonly array $data,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/storefront/redirects';
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function defaultBody(): array
    {
        return $this->data;
    }
}
