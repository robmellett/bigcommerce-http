<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Shipping;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete customs information for products.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/shipping-v3
 */
class DeleteProductsCustomsInformationRequest extends Request
{
    protected Method $method = Method::DELETE;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['product_id:in' => '123,124']
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/shipping/products/customs-information';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
