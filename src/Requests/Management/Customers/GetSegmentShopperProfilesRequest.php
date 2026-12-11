<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Customers;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get the Shopper Profiles in a Segment.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/customer-segmentation
 */
class GetSegmentShopperProfilesRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['limit' => 50]
     */
    public function __construct(
        protected readonly string $segmentId,
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/segments/{$this->segmentId}/shopper-profiles";
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
