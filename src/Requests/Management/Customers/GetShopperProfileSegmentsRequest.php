<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Customers;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get the Segments a Shopper Profile belongs to.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/customer-segmentation
 */
class GetShopperProfileSegmentsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['limit' => 50]
     */
    public function __construct(
        protected readonly string $shopperProfileId,
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/shopper-profiles/{$this->shopperProfileId}/segments";
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
