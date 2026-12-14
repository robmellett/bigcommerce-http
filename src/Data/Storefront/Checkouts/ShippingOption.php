<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Storefront\Checkouts;

readonly class ShippingOption
{
    public function __construct(
        public string $id,
        public ?string $type,
        public ?string $description,
        public ?string $imageUrl,
        public float $cost,
        public ?string $transitTime,
        public ?bool $isRecommended,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) $data['id'],
            type: $data['type'] ?? null,
            description: $data['description'] ?? null,
            imageUrl: $data['imageUrl'] ?? null,
            cost: (float) ($data['cost'] ?? 0),
            transitTime: $data['transitTime'] ?? null,
            isRecommended: isset($data['isRecommended']) ? (bool) $data['isRecommended'] : null,
        );
    }
}
