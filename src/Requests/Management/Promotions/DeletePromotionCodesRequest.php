<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Promotions;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete multiple coupon codes from a Promotion.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/promotions
 */
class DeletePromotionCodesRequest extends Request
{
    protected Method $method = Method::DELETE;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['id:in' => '77,78']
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
