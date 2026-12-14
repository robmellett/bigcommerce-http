<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Storefront\Carts;

use DateTimeImmutable;

/**
 * @see https://developer.bigcommerce.com/docs/rest-storefront/carts
 */
readonly class Cart
{
    /**
     * @param  list<CartCoupon>  $coupons
     * @param  list<CartDiscount>  $discounts
     */
    public function __construct(
        public string $id,
        public int $customerId,
        public ?string $email,
        public string $currencyCode,
        public bool $isTaxIncluded,
        public float $baseAmount,
        public float $discountAmount,
        public float $cartAmount,
        public array $coupons,
        public array $discounts,
        public CartLineItems $lineItems,
        public ?string $locale,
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
            id: (string) $data['id'],
            customerId: (int) ($data['customerId'] ?? 0),
            email: $data['email'] ?? null,
            currencyCode: (string) ($data['currency']['code'] ?? ''),
            isTaxIncluded: (bool) ($data['isTaxIncluded'] ?? false),
            baseAmount: (float) ($data['baseAmount'] ?? 0),
            discountAmount: (float) ($data['discountAmount'] ?? 0),
            cartAmount: (float) ($data['cartAmount'] ?? 0),
            coupons: array_map(CartCoupon::fromArray(...), $data['coupons'] ?? []),
            discounts: array_map(CartDiscount::fromArray(...), $data['discounts'] ?? []),
            lineItems: CartLineItems::fromArray($data['lineItems'] ?? []),
            locale: $data['locale'] ?? null,
            createdTime: isset($data['createdTime']) ? new DateTimeImmutable($data['createdTime']) : null,
            updatedTime: isset($data['updatedTime']) ? new DateTimeImmutable($data['updatedTime']) : null,
        );
    }
}
