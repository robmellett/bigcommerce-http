<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Checkouts;

use RobMellett\BigcommerceHttp\Data\Payload;

/**
 * A cart line item, and how many of it, to ship in a consignment.
 */
readonly class ConsignmentLineItemPayload extends Payload
{
    public function __construct(
        public string $itemId,
        public int $quantity,
    ) {
    }

    public function toArray(): array
    {
        return [
            'item_id' => $this->itemId,
            'quantity' => $this->quantity,
        ];
    }
}
