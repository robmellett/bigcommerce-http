<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Brands;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete a Brand's image.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/catalog/brands
 */
class DeleteBrandImageRequest extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        protected readonly int $brandId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/catalog/brands/{$this->brandId}/image";
    }
}
