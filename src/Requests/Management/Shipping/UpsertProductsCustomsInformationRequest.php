<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Shipping;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create or update customs information for products.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/shipping-v3
 */
class UpsertProductsCustomsInformationRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  array<int, array<string, mixed>>  $data  e.g. [['product_id' => 123, 'country_of_origin' => 'AU', 'commodity_description' => 'Notebook', 'international_shipping' => true, 'hs_codes' => ['ALL' => '4820.10']]]
     */
    public function __construct(
        protected readonly array $data,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/shipping/products/customs-information';
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function defaultBody(): array
    {
        return $this->data;
    }
}
