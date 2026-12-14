<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Checkouts;

readonly class ShippingOption
{
    public function __construct(
        public string $id,
        public ?string $type,
        public string $description,
        public float $cost,
        public ?string $imageUrl,
        public ?string $transitTime,
        public ?string $additionalDescription,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $string = fn (string $key): ?string => ($data[$key] ?? '') !== '' ? (string) $data[$key] : null;

        return new self(
            id: (string) $data['id'],
            type: $string('type'),
            description: (string) ($data['description'] ?? ''),
            cost: (float) ($data['cost'] ?? 0),
            imageUrl: $string('image_url'),
            transitTime: $string('transit_time'),
            additionalDescription: $string('additional_description'),
        );
    }
}
