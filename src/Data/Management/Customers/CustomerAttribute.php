<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Customers;

/**
 * A customer's value for a store-defined customer attribute.
 */
readonly class CustomerAttribute
{
    public function __construct(
        public ?int $id,
        public int $attributeId,
        public string $attributeValue,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: isset($data['id']) ? (int) $data['id'] : null,
            attributeId: (int) $data['attribute_id'],
            attributeValue: (string) ($data['attribute_value'] ?? ''),
        );
    }
}
