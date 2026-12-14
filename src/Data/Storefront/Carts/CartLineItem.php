<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Storefront\Carts;

/**
 * A physical or digital product line item on a Cart. isShippingRequired is only set on physical items.
 */
readonly class CartLineItem
{
    /**
     * @param  list<CartLineItemOption>  $options
     */
    public function __construct(
        public string $id,
        public int $productId,
        public ?int $variantId,
        public ?string $parentId,
        public ?string $sku,
        public string $name,
        public ?string $brand,
        public ?string $url,
        public int $quantity,
        public bool $isTaxable,
        public ?bool $isShippingRequired,
        public ?string $imageUrl,
        public float $discountAmount,
        public float $couponAmount,
        public float $originalPrice,
        public float $listPrice,
        public float $salePrice,
        public float $extendedListPrice,
        public float $extendedSalePrice,
        public array $options,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) $data['id'],
            productId: (int) $data['productId'],
            variantId: isset($data['variantId']) ? (int) $data['variantId'] : null,
            parentId: isset($data['parentId']) ? (string) $data['parentId'] : null,
            sku: $data['sku'] ?? null,
            name: (string) ($data['name'] ?? ''),
            brand: $data['brand'] ?? null,
            url: $data['url'] ?? null,
            quantity: (int) $data['quantity'],
            isTaxable: (bool) ($data['isTaxable'] ?? false),
            isShippingRequired: isset($data['isShippingRequired']) ? (bool) $data['isShippingRequired'] : null,
            imageUrl: $data['imageUrl'] ?? null,
            discountAmount: (float) ($data['discountAmount'] ?? 0),
            couponAmount: (float) ($data['couponAmount'] ?? 0),
            originalPrice: (float) ($data['originalPrice'] ?? 0),
            listPrice: (float) ($data['listPrice'] ?? 0),
            salePrice: (float) ($data['salePrice'] ?? 0),
            extendedListPrice: (float) ($data['extendedListPrice'] ?? 0),
            extendedSalePrice: (float) ($data['extendedSalePrice'] ?? 0),
            options: array_map(CartLineItemOption::fromArray(...), $data['options'] ?? []),
        );
    }
}
