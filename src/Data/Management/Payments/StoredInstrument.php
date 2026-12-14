<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Payments;

/**
 * A card or account the customer has saved with the payment method. Pay with it by passing $token to
 * StoredCardInstrument or StoredPayPalAccountInstrument.
 */
readonly class StoredInstrument
{
    public function __construct(
        public string $type,
        public string $token,
        public bool $isDefault,
        public ?string $brand,
        public ?string $last4,
        public ?int $expiryMonth,
        public ?int $expiryYear,
        public ?string $issuerIdentificationNumber,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            type: (string) ($data['type'] ?? ''),
            token: (string) $data['token'],
            isDefault: (bool) ($data['is_default'] ?? false),
            brand: $data['brand'] ?? null,
            last4: $data['last_4'] ?? null,
            expiryMonth: isset($data['expiry_month']) ? (int) $data['expiry_month'] : null,
            expiryYear: isset($data['expiry_year']) ? (int) $data['expiry_year'] : null,
            issuerIdentificationNumber: $data['issuer_identification_number'] ?? null,
        );
    }
}
