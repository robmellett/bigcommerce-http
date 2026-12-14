<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Carts;

readonly class CartGiftCertificate
{
    public function __construct(
        public string $id,
        public string $name,
        public string $theme,
        public float $amount,
        public bool $isTaxable,
        public GiftCertificateContact $sender,
        public GiftCertificateContact $recipient,
        public ?string $message,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) $data['id'],
            name: (string) ($data['name'] ?? ''),
            theme: (string) ($data['theme'] ?? ''),
            amount: (float) ($data['amount'] ?? 0),
            isTaxable: (bool) ($data['is_taxable'] ?? $data['taxable'] ?? false),
            sender: GiftCertificateContact::fromArray($data['sender'] ?? []),
            recipient: GiftCertificateContact::fromArray($data['recipient'] ?? []),
            message: $data['message'] ?? null,
        );
    }
}
