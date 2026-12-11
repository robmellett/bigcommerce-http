<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Tax;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete Tax Zones.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/tax
 */
class DeleteTaxZonesRequest extends Request
{
    protected Method $method = Method::DELETE;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['id:in' => '3,4']
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/tax/zones';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
