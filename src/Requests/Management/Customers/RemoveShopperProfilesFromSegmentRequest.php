<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Customers;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Remove Shopper Profiles from a Segment.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/customer-segmentation
 */
class RemoveShopperProfilesFromSegmentRequest extends Request
{
    protected Method $method = Method::DELETE;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['id:in' => '7a6b5c4d-3e2f-4a1b-8c9d-0e1f2a3b4c5d']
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
