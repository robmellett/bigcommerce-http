<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Brands;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create multiple Brand Metafields.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/catalog/brands
 */
class CreateBrandsMetafieldsRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<int, array<string, mixed>>  $data  e.g. [['resource_id' => 35, 'namespace' => 'Warehouse', 'key' => 'Location', 'value' => 'A1', 'permission_set' => 'write']]
     */
    public function __construct(
        protected readonly array $data,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/catalog/brands/metafields';
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function defaultBody(): array
    {
        return $this->data;
    }
}
