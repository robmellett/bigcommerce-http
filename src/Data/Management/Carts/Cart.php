<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Carts;

use DateTimeImmutable;

/**
 * @see https://developer.bigcommerce.com/docs/rest-management/carts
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
        public ?int $channelId,
        public ?string $email,
        public string $currencyCode,
        public bool $taxIncluded,
        public float $baseAmount,
        public float $discountAmount,
        public float $cartAmount,
        public array $coupons,
        public array $discounts,
        public CartLineItems $lineItems,
        public ?string $locale,
        public ?string $parentId,
        public ?CartRedirectUrls $redirectUrls,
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
            customerId: (int) ($data['customer_id'] ?? 0),
            channelId: isset($data['channel_id']) ? (int) $data['channel_id'] : null,
            email: $data['email'] ?? null,
            currencyCode: (string) ($data['currency']['code'] ?? ''),
            taxIncluded: (bool) ($data['tax_included'] ?? false),
            baseAmount: (float) ($data['base_amount'] ?? 0),
            discountAmount: (float) ($data['discount_amount'] ?? 0),
            cartAmount: (float) ($data['cart_amount'] ?? 0),
            coupons: array_map(CartCoupon::fromArray(...), $data['coupons'] ?? []),
            discounts: array_map(CartDiscount::fromArray(...), $data['discounts'] ?? []),
            lineItems: CartLineItems::fromArray($data['line_items'] ?? []),
            locale: $data['locale'] ?? null,
            parentId: $data['parent_id'] ?? null,
            redirectUrls: isset($data['redirect_urls']) ? CartRedirectUrls::fromArray($data['redirect_urls']) : null,
            createdTime: isset($data['created_time']) ? new DateTimeImmutable($data['created_time']) : null,
            updatedTime: isset($data['updated_time']) ? new DateTimeImmutable($data['updated_time']) : null,
        );
    }
}
