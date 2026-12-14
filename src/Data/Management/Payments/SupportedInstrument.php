<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Payments;

readonly class SupportedInstrument
{
    /**
     * @param  string  $instrumentType  e.g. VISA, MASTERCARD, AMEX, STORED_CARD
     */
    public function __construct(
        public string $instrumentType,
        public bool $verificationValueRequired,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            instrumentType: (string) $data['instrument_type'],
            verificationValueRequired: (bool) ($data['verification_value_required'] ?? false),
        );
    }
}
