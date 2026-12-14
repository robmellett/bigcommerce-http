<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Payments\Instruments;

readonly class StoredPayPalAccountInstrument extends PaymentInstrument
{
    public function __construct(
        public string $token,
    ) {
    }

    public function toArray(): array
    {
        return [
            'type' => 'stored_paypal_account',
            'token' => $this->token,
        ];
    }
}
