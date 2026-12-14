<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Carts;

readonly class CartCoupon
{
    public function __construct(
        public string $code,
        public ?string $id,
        public ?string $couponType,
        public float $discountedAmount,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            code: (string) $data['code'],
            id: isset($data['id']) ? (string) $data['id'] : null,
            couponType: isset($data['coupon_type']) ? (string) $data['coupon_type'] : null,
            discountedAmount: (float) ($data['discounted_amount'] ?? 0),
        );
    }
}
