<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Promotions;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get the coupon codes for a Promotion.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/promotions
 */
class GetPromotionCodesRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['limit' => 50]
     */
    public function __construct(
        protected readonly int $promotionId,
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/promotions/{$this->promotionId}/codes";
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
