<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Payments;

use RobMellett\BigcommerceHttp\Data\Payload;

/**
 * Body for CreatePaymentAccessTokenRequest.
 *
 * @see https://developer.bigcommerce.com/docs/rest-payments/tokens#create-access-token
 */
readonly class CreatePaymentAccessTokenPayload extends Payload
{
    public function __construct(
        public int $orderId,
        public ?bool $isRecurring = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'order' => $this->withoutEmptyValues([
                'id' => $this->orderId,
                'is_recurring' => $this->isRecurring,
            ]),
        ];
    }
}
