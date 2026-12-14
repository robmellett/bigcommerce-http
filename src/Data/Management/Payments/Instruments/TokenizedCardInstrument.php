<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Payments\Instruments;

readonly class TokenizedCardInstrument extends PaymentInstrument
{
    public function __construct(
        public string $token,
        public ?string $iin = null,
        public ?string $lastFourDigits = null,
        public ?string $expirationMonth = null,
        public ?string $expirationYear = null,
    ) {
    }

    public function toArray(): array
    {
        return $this->withoutEmptyValues([
            'type' => 'tokenized_card',
            'token' => $this->token,
            'iin' => $this->iin,
            'last_four_digits' => $this->lastFourDigits,
            'expiration_month' => $this->expirationMonth,
            'expiration_year' => $this->expirationYear,
        ]);
    }
}
