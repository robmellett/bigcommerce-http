<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Checkouts;

readonly class ConsignmentCouponDiscount
{
    public function __construct(
        public string $code,
        public float $amount,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            code: (string) ($data['code'] ?? ''),
            amount: (float) ($data['amount'] ?? 0),
        );
    }
}
