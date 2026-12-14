<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Payments\Instruments;

readonly class CardInstrument extends PaymentInstrument
{
    public function __construct(
        public string $cardholderName,
        public string $number,
        public int $expiryMonth,
        public int $expiryYear,
        public ?string $verificationValue = null,
        public ?int $issueMonth = null,
        public ?int $issueYear = null,
        public ?int $issueNumber = null,
    ) {
    }

    public function toArray(): array
    {
        return $this->withoutEmptyValues([
            'type' => 'card',
            'cardholder_name' => $this->cardholderName,
            'number' => $this->number,
            'expiry_month' => $this->expiryMonth,
            'expiry_year' => $this->expiryYear,
            'verification_value' => $this->verificationValue,
            'issue_month' => $this->issueMonth,
            'issue_year' => $this->issueYear,
            'issue_number' => $this->issueNumber,
        ]);
    }
}
