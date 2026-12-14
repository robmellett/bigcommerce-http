<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Checkouts;

use DateTimeImmutable;
use RobMellett\BigcommerceHttp\Data\Management\Carts\CartCoupon;
use RobMellett\BigcommerceHttp\Data\Management\Carts\CartDiscount;
use RobMellett\BigcommerceHttp\Data\Management\Carts\CartLineItems;

/**
 * The cart embedded in a Checkout. Unlike a Cart from the Carts API it reports its total both
 * including and excluding tax (`cart_amount_inc_tax` / `cart_amount_ex_tax`) instead of a single `cart_amount`.
 */
readonly class CheckoutCart
{
    /**
     * @param  list<CartCoupon>  $coupons
     * @param  list<CartDiscount>  $discounts
     */
    public function __construct(
        public string $id,
        public int $customerId,
        public ?int $channelId,
        public ?string $email,
        public string $currencyCode,
        public float $baseAmount,
        public float $discountAmount,
        public float $cartAmountIncTax,
        public float $cartAmountExTax,
        public array $coupons,
        public array $discounts,
        public CartLineItems $lineItems,
        public ?DateTimeImmutable $createdTime,
        public ?DateTimeImmutable $updatedTime,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            customerId: (int) ($data['customer_id'] ?? 0),
            channelId: isset($data['channel_id']) ? (int) $data['channel_id'] : null,
            email: ($data['email'] ?? '') !== '' ? (string) $data['email'] : null,
            currencyCode: (string) ($data['currency']['code'] ?? ''),
            baseAmount: (float) ($data['base_amount'] ?? 0),
            discountAmount: (float) ($data['discount_amount'] ?? 0),
            cartAmountIncTax: (float) ($data['cart_amount_inc_tax'] ?? 0),
            cartAmountExTax: (float) ($data['cart_amount_ex_tax'] ?? 0),
            coupons: array_map(CartCoupon::fromArray(...), $data['coupons'] ?? []),
            discounts: array_map(CartDiscount::fromArray(...), $data['discounts'] ?? []),
            lineItems: CartLineItems::fromArray($data['line_items'] ?? []),
            createdTime: isset($data['created_time']) ? new DateTimeImmutable($data['created_time']) : null,
            updatedTime: isset($data['updated_time']) ? new DateTimeImmutable($data['updated_time']) : null,
        );
    }
}
