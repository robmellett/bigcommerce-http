<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Payments\Instruments;

readonly class StoredCardInstrument extends PaymentInstrument
{
    public function __construct(
        public string $token,
        public ?string $verificationValue = null,
    ) {
    }

    public function toArray(): array
    {
        return $this->withoutEmptyValues([
            'type' => 'stored_card',
            'token' => $this->token,
            'verification_value' => $this->verificationValue,
        ]);
    }
}
