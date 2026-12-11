<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Promotions;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete a Promotion.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/promotions
 */
class DeletePromotionRequest extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        protected readonly int $promotionId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/promotions/{$this->promotionId}";
    }
}
