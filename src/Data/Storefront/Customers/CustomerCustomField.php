<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Storefront\Customers;

use RobMellett\BigcommerceHttp\Data\Payload;

/**
 * A value for a custom account signup form field. Multi-select fields take a list of values.
 */
readonly class CustomerCustomField extends Payload
{
    /**
     * @param  string|int|array<int, string|int>  $fieldValue
     */
    public function __construct(
        public string $fieldId,
        public string|int|array $fieldValue,
    ) {
    }

    public function toArray(): array
    {
        return [
            'fieldId' => $this->fieldId,
            'fieldValue' => $this->fieldValue,
        ];
    }
}
