<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Sites;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update a Site's Routes in batch.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/sites
 */
class UpdateSiteRoutesRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  array<int, array<string, mixed>>  $data  e.g. [['id' => 14, 'route' => '/products/{id}']]
     */
    public function __construct(
        protected readonly int $siteId,
        protected readonly array $data,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/sites/{$this->siteId}/routes";
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function defaultBody(): array
    {
        return $this->data;
    }
}
