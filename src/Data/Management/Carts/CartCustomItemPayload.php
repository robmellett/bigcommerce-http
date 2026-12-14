<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Carts;

use RobMellett\BigcommerceHttp\Data\Payload;

/**
 * An item that isn't in the catalog, added to a cart with its own SKU, name and price.
 */
readonly class CartCustomItemPayload extends Payload
{
    public function __construct(
        public string $sku,
        public string $name,
        public int $quantity,
        public float $listPrice,
    ) {
    }

    public function toArray(): array
    {
        return [
            'sku' => $this->sku,
            'name' => $this->name,
            'quantity' => $this->quantity,
            'list_price' => $this->listPrice,
        ];
    }
}
