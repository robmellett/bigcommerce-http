<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Storefront\Checkouts;

use DateTimeImmutable;
use RobMellett\BigcommerceHttp\Data\Storefront\Carts\Cart;

/**
 * @see https://developer.bigcommerce.com/docs/rest-storefront/checkouts
 */
readonly class Checkout
{
    /**
     * @param  list<Consignment>  $consignments
     * @param  list<CheckoutCoupon>  $coupons
     * @param  list<CheckoutTax>  $taxes
     * @param  list<CheckoutGiftCertificate>  $giftCertificates
     */
    public function __construct(
        public string $id,
        public Cart $cart,
        public ?CheckoutAddress $billingAddress,
        public array $consignments,
        public array $coupons,
        public ?int $orderId,
        public float $shippingCostTotal,
        public float $giftWrappingCostTotal,
        public float $handlingCostTotal,
        public float $taxTotal,
        public array $taxes,
        public float $subtotal,
        public float $grandTotal,
        public array $giftCertificates,
        public ?string $customerMessage,
        public float $outstandingBalance,
        public bool $isStoreCreditApplied,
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
            cart: Cart::fromArray($data['cart']),
            billingAddress: ! empty($data['billingAddress']) ? CheckoutAddress::fromArray($data['billingAddress']) : null,
            consignments: array_map(Consignment::fromArray(...), $data['consignments'] ?? []),
            coupons: array_map(CheckoutCoupon::fromArray(...), $data['coupons'] ?? []),
            orderId: isset($data['orderId']) ? (int) $data['orderId'] : null,
            shippingCostTotal: (float) ($data['shippingCostTotal'] ?? 0),
            giftWrappingCostTotal: (float) ($data['giftWrappingCostTotal'] ?? 0),
            handlingCostTotal: (float) ($data['handlingCostTotal'] ?? 0),
            taxTotal: (float) ($data['taxTotal'] ?? 0),
            taxes: array_map(CheckoutTax::fromArray(...), $data['taxes'] ?? []),
            subtotal: (float) ($data['subtotal'] ?? 0),
            grandTotal: (float) ($data['grandTotal'] ?? 0),
            giftCertificates: array_map(CheckoutGiftCertificate::fromArray(...), $data['giftCertificates'] ?? []),
            customerMessage: $data['customerMessage'] ?? null,
            outstandingBalance: (float) ($data['outstandingBalance'] ?? 0),
            isStoreCreditApplied: (bool) ($data['isStoreCreditApplied'] ?? false),
            createdTime: isset($data['createdTime']) ? new DateTimeImmutable($data['createdTime']) : null,
            updatedTime: isset($data['updatedTime']) ? new DateTimeImmutable($data['updatedTime']) : null,
        );
    }

    /**
     * Some Storefront checkout endpoints document a `data` envelope and others return the checkout directly; accept both.
     *
     * @param  array<string, mixed>  $body
     */
    public static function fromResponseBody(array $body): self
    {
        return self::fromArray($body['data'] ?? $body);
    }
}
