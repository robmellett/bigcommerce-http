<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Storefront\Checkouts;

readonly class CheckoutCoupon
{
    public function __construct(
        public string $code,
        public ?int $id,
        public ?string $displayName,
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
            id: isset($data['id']) ? (int) $data['id'] : null,
            displayName: $data['displayName'] ?? null,
            couponType: isset($data['couponType']) ? (string) $data['couponType'] : null,
            discountedAmount: (float) ($data['discountedAmount'] ?? 0),
        );
    }
}
