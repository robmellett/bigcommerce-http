<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Store;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get Store Metafields.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/store-information
 */
class GetStoreMetafieldsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['namespace' => 'Warehouse']
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/store/metafields';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
