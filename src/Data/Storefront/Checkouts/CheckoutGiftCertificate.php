<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Storefront\Checkouts;

use DateTimeImmutable;

/**
 * A gift certificate redeemed against the checkout (not one being purchased, which is a cart line item).
 */
readonly class CheckoutGiftCertificate
{
    public function __construct(
        public string $code,
        public float $balance,
        public float $remaining,
        public float $used,
        public ?DateTimeImmutable $purchaseDate,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            code: (string) $data['code'],
            balance: (float) ($data['balance'] ?? 0),
            remaining: (float) ($data['remaining'] ?? 0),
            used: (float) ($data['used'] ?? 0),
            purchaseDate: ! empty($data['purchaseDate']) ? new DateTimeImmutable($data['purchaseDate']) : null,
        );
    }
}
