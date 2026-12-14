<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Payments\Instruments;

use RobMellett\BigcommerceHttp\Data\Payload;

/**
 * What a payment is made with: a new card, a stored card or PayPal account, a gift certificate, store credit or a tokenized card.
 */
abstract readonly class PaymentInstrument extends Payload
{
}
