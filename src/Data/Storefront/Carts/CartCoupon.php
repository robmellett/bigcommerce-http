<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Storefront\Carts;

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
            couponType: isset($data['couponType']) ? (string) $data['couponType'] : null,
            discountedAmount: (float) ($data['discountedAmount'] ?? 0),
        );
    }
}
