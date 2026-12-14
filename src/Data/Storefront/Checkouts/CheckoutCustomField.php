<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Storefront\Checkouts;

/**
 * A value for a custom address form field. Used both when reading an address and when sending one.
 */
readonly class CheckoutCustomField
{
    /**
     * @param  string|int|array<int, string|int>  $fieldValue
     */
    public function __construct(
        public string $fieldId,
        public string|int|array $fieldValue,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            fieldId: (string) $data['fieldId'],
            fieldValue: $data['fieldValue'] ?? '',
        );
    }

    /**
     * @return array{fieldId: string, fieldValue: string|int|array<int, string|int>}
     */
    public function toArray(): array
    {
        return [
            'fieldId' => $this->fieldId,
            'fieldValue' => $this->fieldValue,
        ];
    }
}
