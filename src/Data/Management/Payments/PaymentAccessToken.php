<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Payments;

/**
 * Pass $id to BigcommerceHttp::payments() to process a payment for the order.
 */
readonly class PaymentAccessToken
{
    public function __construct(
        public string $id,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) $data['id'],
        );
    }
}
