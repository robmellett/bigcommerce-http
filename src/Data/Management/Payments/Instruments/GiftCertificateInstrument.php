<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Payments\Instruments;

readonly class GiftCertificateInstrument extends PaymentInstrument
{
    public function __construct(
        public string $giftCertificateCode,
    ) {
    }

    public function toArray(): array
    {
        return [
            'type' => 'gift_certificate',
            'gift_certificate_code' => $this->giftCertificateCode,
        ];
    }
}
