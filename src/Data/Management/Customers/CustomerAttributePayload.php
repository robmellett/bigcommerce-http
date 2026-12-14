<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Customers;

use RobMellett\BigcommerceHttp\Data\Payload;

readonly class CustomerAttributePayload extends Payload
{
    public function __construct(
        public int $attributeId,
        public string $attributeValue,
    ) {
    }

    public function toArray(): array
    {
        return [
            'attribute_id' => $this->attributeId,
            'attribute_value' => $this->attributeValue,
        ];
    }
}
