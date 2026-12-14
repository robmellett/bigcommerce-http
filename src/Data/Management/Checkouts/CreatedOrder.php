<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Checkouts;

/**
 * The order created from a checkout by CreateOrderFromCheckoutRequest. The order starts in the
 * Incomplete status; take payment for it with the Payments API to move it on.
 */
readonly class CreatedOrder
{
    public function __construct(
        public int $id,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) $data['id'],
        );
    }
}
