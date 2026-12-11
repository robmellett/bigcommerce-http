<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Brands;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create a Brand.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/catalog/brands
 */
class CreateBrandRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['name' => 'Smith Journal', 'page_title' => 'Smith Journal']
     */
    public function __construct(
        protected readonly array $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/catalog/brands';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
