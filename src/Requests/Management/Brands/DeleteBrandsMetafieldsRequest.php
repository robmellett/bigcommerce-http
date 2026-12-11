<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Brands;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Delete multiple Brand Metafields.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/catalog/brands
 */
class DeleteBrandsMetafieldsRequest extends Request implements HasBody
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
        return '/catalog/brands/metafields';
    }

    /**
     * @return array<int, int>
     */
    protected function defaultBody(): array
    {
        return $this->ids;
    }
}
