<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Products;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update a Variant Option value.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/catalog/product-variant-options
 */
class UpdateProductOptionValueRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['label' => 'Medium (M)']
     */
    public function __construct(
        protected readonly int $productId,
        protected readonly int $optionId,
        protected readonly int $valueId,
        protected readonly array $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/catalog/products/{$this->productId}/options/{$this->optionId}/values/{$this->valueId}";
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
