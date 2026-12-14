<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Carts;

/**
 * A physical or digital product line item on a Cart.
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
        public ?string $url,
        public int $quantity,
        public bool $isTaxable,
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
            productId: (int) $data['product_id'],
            variantId: isset($data['variant_id']) ? (int) $data['variant_id'] : null,
            parentId: isset($data['parent_id']) ? (string) $data['parent_id'] : null,
            sku: $data['sku'] ?? null,
            name: (string) ($data['name'] ?? ''),
            url: $data['url'] ?? null,
            quantity: (int) $data['quantity'],
            isTaxable: (bool) ($data['is_taxable'] ?? false),
            imageUrl: $data['image_url'] ?? null,
            discountAmount: (float) ($data['discount_amount'] ?? 0),
            couponAmount: (float) ($data['coupon_amount'] ?? 0),
            originalPrice: (float) ($data['original_price'] ?? 0),
            listPrice: (float) ($data['list_price'] ?? 0),
            salePrice: (float) ($data['sale_price'] ?? 0),
            extendedListPrice: (float) ($data['extended_list_price'] ?? 0),
            extendedSalePrice: (float) ($data['extended_sale_price'] ?? 0),
            options: array_map(CartLineItemOption::fromArray(...), $data['options'] ?? []),
        );
    }
}
