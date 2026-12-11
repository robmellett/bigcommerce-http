<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Brands;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete a Brand Metafield.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/catalog/brands
 */
class DeleteBrandMetafieldRequest extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        protected readonly int $brandId,
        protected readonly int $metafieldId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/catalog/brands/{$this->brandId}/metafields/{$this->metafieldId}";
    }
}
