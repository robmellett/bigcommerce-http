<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Checkouts;

use DateTimeImmutable;
use RobMellett\BigcommerceHttp\Data\Management\Carts\CartCoupon;

/**
 * @see https://developer.bigcommerce.com/docs/rest-management/checkouts
 */
readonly class Checkout
{
    /**
     * @param  list<Consignment>  $consignments
     * @param  list<CheckoutTax>  $taxes
     * @param  list<CartCoupon>  $coupons
     */
    public function __construct(
        public string $id,
        public CheckoutCart $cart,
        public ?CheckoutAddress $billingAddress,
        public array $consignments,
        public array $taxes,
        public array $coupons,
        public ?int $orderId,
        public float $shippingCostTotalIncTax,
        public float $shippingCostTotalExTax,
        public float $handlingCostTotalIncTax,
        public float $handlingCostTotalExTax,
        public float $taxTotal,
        public float $subtotalIncTax,
        public float $subtotalExTax,
        public float $grandTotal,
        public ?string $customerMessage,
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
            cart: CheckoutCart::fromArray($data['cart'] ?? []),
            billingAddress: ! empty($data['billing_address']) ? CheckoutAddress::fromArray($data['billing_address']) : null,
            consignments: array_map(Consignment::fromArray(...), $data['consignments'] ?? []),
            taxes: array_map(CheckoutTax::fromArray(...), $data['taxes'] ?? []),
            coupons: array_map(CartCoupon::fromArray(...), $data['coupons'] ?? []),
            orderId: ! empty($data['order_id']) ? (int) $data['order_id'] : null,
            shippingCostTotalIncTax: (float) ($data['shipping_cost_total_inc_tax'] ?? 0),
            shippingCostTotalExTax: (float) ($data['shipping_cost_total_ex_tax'] ?? 0),
            handlingCostTotalIncTax: (float) ($data['handling_cost_total_inc_tax'] ?? 0),
            handlingCostTotalExTax: (float) ($data['handling_cost_total_ex_tax'] ?? 0),
            taxTotal: (float) ($data['tax_total'] ?? 0),
            subtotalIncTax: (float) ($data['subtotal_inc_tax'] ?? 0),
            subtotalExTax: (float) ($data['subtotal_ex_tax'] ?? 0),
            grandTotal: (float) ($data['grand_total'] ?? 0),
            customerMessage: ($data['customer_message'] ?? '') !== '' ? (string) $data['customer_message'] : null,
            createdTime: isset($data['created_time']) ? new DateTimeImmutable($data['created_time']) : null,
            updatedTime: isset($data['updated_time']) ? new DateTimeImmutable($data['updated_time']) : null,
        );
    }

    /**
     * Whether an order has already been created from this checkout.
     */
    public function hasOrder(): bool
    {
        return $this->orderId !== null;
    }
}
