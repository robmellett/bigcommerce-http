<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Promotions;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get all Promotions.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/promotions
 */
class GetPromotionsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['status' => 'ENABLED', 'redemption_type' => 'COUPON']
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/promotions';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
