<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\ManagementV2\Orders;

use RobMellett\BigcommerceHttp\Data\Payload;

/**
 * A product option value chosen for a catalog product on a v2 Order. `id` is the product's option (or modifier) ID;
 * `value` is the option value ID, or free text for text-style modifiers.
 */
readonly class OrderProductOptionPayload extends Payload
{
    public function __construct(
        public int $id,
        public string $value,
    ) {
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'value' => $this->value,
        ];
    }
}
