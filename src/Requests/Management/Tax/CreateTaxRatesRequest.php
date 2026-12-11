<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Tax;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create Tax Rates.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/tax
 */
class CreateTaxRatesRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<int, array<string, mixed>>  $data  e.g. [['tax_zone_id' => 3, 'name' => 'GST', 'enabled' => true, 'class_rates' => [['rate' => 10, 'tax_class_id' => 0]]]]
     */
    public function __construct(
        protected readonly array $data,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/tax/rates';
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function defaultBody(): array
    {
        return $this->data;
    }
}
