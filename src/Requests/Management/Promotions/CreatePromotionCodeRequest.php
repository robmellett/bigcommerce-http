<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Promotions;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create a coupon code for a Promotion.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/promotions
 */
class CreatePromotionCodeRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['code' => 'SAVE10', 'max_uses' => 100, 'max_uses_per_customer' => 1]
     */
    public function __construct(
        protected readonly int $promotionId,
        protected readonly array $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/promotions/{$this->promotionId}/codes";
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
