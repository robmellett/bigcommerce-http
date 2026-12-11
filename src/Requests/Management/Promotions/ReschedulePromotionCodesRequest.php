<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Promotions;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Reschedule multiple coupon codes on a Promotion.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/promotions
 */
class ReschedulePromotionCodesRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['ids' => [77, 78], 'start_date' => '2026-12-20T00:00:00+00:00', 'end_date' => '2027-01-05T00:00:00+00:00']
     */
    public function __construct(
        protected readonly int $promotionId,
        protected readonly array $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/promotions/{$this->promotionId}/reschedulecodes";
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
