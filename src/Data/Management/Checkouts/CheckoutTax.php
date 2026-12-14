<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Checkouts;

readonly class CheckoutTax
{
    public function __construct(
        public string $name,
        public float $amount,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: (string) ($data['name'] ?? ''),
            amount: (float) ($data['amount'] ?? 0),
        );
    }
}
