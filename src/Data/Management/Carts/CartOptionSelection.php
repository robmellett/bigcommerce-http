<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Carts;

use RobMellett\BigcommerceHttp\Data\Payload;

/**
 * A product option or modifier value chosen for a cart line item. Text-style modifiers take a string value.
 */
readonly class CartOptionSelection extends Payload
{
    public function __construct(
        public int $optionId,
        public int|string $optionValue,
    ) {
    }

    public function toArray(): array
    {
        return [
            'option_id' => $this->optionId,
            'option_value' => $this->optionValue,
        ];
    }
}
