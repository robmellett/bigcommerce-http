<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Checkouts;

/**
 * A group of checkout line items shipped to one address with one shipping option.
 */
readonly class Consignment
{
    /**
     * @param  list<ShippingOption>  $availableShippingOptions  only populated when requested with `include=consignments.available_shipping_options`
     * @param  list<ConsignmentCouponDiscount>  $couponDiscounts
     * @param  list<string>  $lineItemIds
     */
    public function __construct(
        public string $id,
        public ?CheckoutAddress $address,
        public array $availableShippingOptions,
        public ?ShippingOption $selectedShippingOption,
        public ?int $selectedPickupMethodId,
        public array $couponDiscounts,
        public float $shippingCostIncTax,
        public float $shippingCostExTax,
        public float $handlingCostIncTax,
        public float $handlingCostExTax,
        public array $lineItemIds,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        // The spec documents the address as `address` but also lists an empty `shippingAddress` object; accept any of the spellings.
        $address = $data['address'] ?? $data['shipping_address'] ?? $data['shippingAddress'] ?? null;

        return new self(
            id: (string) $data['id'],
            address: ! empty($address) ? CheckoutAddress::fromArray($address) : null,
            availableShippingOptions: array_map(ShippingOption::fromArray(...), $data['available_shipping_options'] ?? []),
            selectedShippingOption: ! empty($data['selected_shipping_option']) ? ShippingOption::fromArray($data['selected_shipping_option']) : null,
            selectedPickupMethodId: isset($data['selected_pickup_option']['pickup_method_id']) ? (int) $data['selected_pickup_option']['pickup_method_id'] : null,
            couponDiscounts: array_map(ConsignmentCouponDiscount::fromArray(...), $data['coupon_discounts'] ?? []),
            shippingCostIncTax: (float) ($data['shipping_cost_inc_tax'] ?? 0),
            shippingCostExTax: (float) ($data['shipping_cost_ex_tax'] ?? 0),
            handlingCostIncTax: (float) ($data['handling_cost_inc_tax'] ?? 0),
            handlingCostExTax: (float) ($data['handling_cost_ex_tax'] ?? 0),
            lineItemIds: array_map(strval(...), $data['line_item_ids'] ?? []),
        );
    }
}
