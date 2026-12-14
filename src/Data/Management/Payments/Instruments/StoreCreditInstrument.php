<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Payments\Instruments;

readonly class StoreCreditInstrument extends PaymentInstrument
{
    public function toArray(): array
    {
        return [
            'type' => 'store_credit',
        ];
    }
}
