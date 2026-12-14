<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Carts;

readonly class CartDiscount
{
    public function __construct(
        public string $id,
        public float $discountedAmount,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) $data['id'],
            discountedAmount: (float) ($data['discounted_amount'] ?? 0),
        );
    }
}
