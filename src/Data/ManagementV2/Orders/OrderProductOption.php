<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\ManagementV2\Orders;

readonly class OrderProductOption
{
    public function __construct(
        public int $id,
        public ?int $optionId,
        public ?int $productOptionId,
        public ?string $name,
        public ?string $displayName,
        public ?string $displayValue,
        public ?string $value,
        public ?string $type,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) $data['id'],
            optionId: isset($data['option_id']) ? (int) $data['option_id'] : null,
            productOptionId: isset($data['product_option_id']) ? (int) $data['product_option_id'] : null,
            name: $data['name'] ?? null,
            displayName: $data['display_name'] ?? null,
            displayValue: $data['display_value'] ?? null,
            value: isset($data['value']) ? (string) $data['value'] : null,
            type: $data['type'] ?? null,
        );
    }
}
