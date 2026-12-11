<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Customers;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Add Shopper Profiles to a Segment. Up to 50 shopper profile IDs per
 * request.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/customer-segmentation
 */
class AddShopperProfilesToSegmentRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<int, string>  $ids  e.g. ['7a6b5c4d-3e2f-4a1b-8c9d-0e1f2a3b4c5d']
     */
    public function __construct(
        protected readonly string $segmentId,
        protected readonly array $ids,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/segments/{$this->segmentId}/shopper-profiles";
    }

    /**
     * @return array<int, string>
     */
    protected function defaultBody(): array
    {
        return $this->ids;
    }
}
