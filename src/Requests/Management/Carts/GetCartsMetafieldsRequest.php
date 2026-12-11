<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Carts;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get metafields across all Carts.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/carts
 */
class GetCartsMetafieldsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['namespace' => 'App']
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/carts/metafields';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
