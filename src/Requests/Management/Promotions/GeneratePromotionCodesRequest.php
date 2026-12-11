<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Promotions;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Generate multiple coupon codes for a Promotion.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/promotions
 */
class GeneratePromotionCodesRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['batch_size' => 100, 'prefix' => 'XMAS-', 'max_uses' => 1]
     */
    public function __construct(
        protected readonly int $promotionId,
        protected readonly array $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/promotions/{$this->promotionId}/codegen";
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
