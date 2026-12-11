<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Products;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Delete multiple Variant Metafields.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/catalog/product-variants/metafields
 */
class DeleteVariantsMetafieldsRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::DELETE;

    /**
     * @param  array<int, int>  $ids  e.g. [42, 43]
     */
    public function __construct(
        protected readonly array $ids,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/catalog/variants/metafields';
    }

    /**
     * @return array<int, int>
     */
    protected function defaultBody(): array
    {
        return $this->ids;
    }
}
