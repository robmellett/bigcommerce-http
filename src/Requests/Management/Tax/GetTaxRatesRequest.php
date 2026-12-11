<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Tax;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get all Tax Rates.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/tax
 */
class GetTaxRatesRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['tax_zone_id:in' => '3']
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/tax/rates';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
