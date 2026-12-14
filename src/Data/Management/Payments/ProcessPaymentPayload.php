<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Payments;

use RobMellett\BigcommerceHttp\Data\Management\Payments\Instruments\PaymentInstrument;
use RobMellett\BigcommerceHttp\Data\Payload;

/**
 * Body for ProcessPaymentRequest.
 *
 * @see https://developer.bigcommerce.com/docs/rest-payments/processing#process-payment
 */
readonly class ProcessPaymentPayload extends Payload
{
    /**
     * @param  string  $paymentMethodId  the id of an AcceptedPaymentMethod, e.g. stripe.card
     */
    public function __construct(
        public PaymentInstrument $instrument,
        public string $paymentMethodId,
        public ?bool $saveInstrument = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'payment' => $this->withoutEmptyValues([
                'instrument' => $this->instrument->toArray(),
                'payment_method_id' => $this->paymentMethodId,
                'save_instrument' => $this->saveInstrument,
            ]),
        ];
    }
}
