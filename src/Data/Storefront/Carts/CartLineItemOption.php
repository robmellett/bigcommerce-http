<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Storefront\Carts;

readonly class CartLineItemOption
{
    public function __construct(
        public string $name,
        public ?int $nameId,
        public string $value,
        public ?int $valueId,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: (string) ($data['name'] ?? ''),
            nameId: isset($data['nameId']) ? (int) $data['nameId'] : null,
            value: (string) ($data['value'] ?? ''),
            valueId: isset($data['valueId']) ? (int) $data['valueId'] : null,
        );
    }
}
