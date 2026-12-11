<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Products;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create a Variant image from a URL. The image is fetched from the given
 * `image_url`.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/catalog/product-variants
 */
class CreateProductVariantImageRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['image_url' => 'https://example.com/images/sm-13-red.jpg']
     */
    public function __construct(
        protected readonly int $productId,
        protected readonly int $variantId,
        protected readonly array $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/catalog/products/{$this->productId}/variants/{$this->variantId}/image";
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
