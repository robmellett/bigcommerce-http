<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Storefront\Checkouts;

use RobMellett\BigcommerceHttp\Data\Payload;

/**
 * A cart line item (by its line item id, not product id) and how many of it a consignment holds.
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
            'itemId' => $this->itemId,
            'quantity' => $this->quantity,
        ];
    }
}
