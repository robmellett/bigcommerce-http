<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Categories;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update the product sort order for a Category.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/catalog/categories
 */
class UpdateCategoryProductSortOrderRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  array<int, array<string, mixed>>  $data  e.g. [['product_id' => 123, 'sort_order' => 1], ['product_id' => 124, 'sort_order' => 2]]
     */
    public function __construct(
        protected readonly int $categoryId,
        protected readonly array $data,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/catalog/categories/{$this->categoryId}/products/sort-order";
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function defaultBody(): array
    {
        return $this->data;
    }
}
