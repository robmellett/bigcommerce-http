<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Carts;

readonly class CartCustomItem
{
    public function __construct(
        public string $id,
        public ?string $sku,
        public string $name,
        public int $quantity,
        public float $listPrice,
        public ?float $extendedListPrice,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) $data['id'],
            sku: $data['sku'] ?? null,
            name: (string) ($data['name'] ?? ''),
            quantity: (int) $data['quantity'],
            listPrice: (float) ($data['list_price'] ?? 0),
            extendedListPrice: isset($data['extended_list_price']) ? (float) $data['extended_list_price'] : null,
        );
    }
}
