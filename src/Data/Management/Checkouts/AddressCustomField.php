<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Checkouts;

/**
 * A value for a custom address form field. Used both when reading a checkout address and when sending one.
 */
readonly class AddressCustomField
{
    public function __construct(
        public string $fieldId,
        public string $fieldValue,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            fieldId: (string) ($data['field_id'] ?? ''),
            fieldValue: (string) ($data['field_value'] ?? ''),
        );
    }

    /**
     * @return array{field_id: string, field_value: string}
     */
    public function toArray(): array
    {
        return [
            'field_id' => $this->fieldId,
            'field_value' => $this->fieldValue,
        ];
    }
}
