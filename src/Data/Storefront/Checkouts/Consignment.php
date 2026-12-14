<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Storefront\Checkouts;

/**
 * A group of checkout line items shipped to one address (or collected via one pickup method).
 */
readonly class Consignment
{
    /**
     * @param  list<ShippingOption>  $availableShippingOptions  only returned when requested with include=consignments.availableShippingOptions
     * @param  list<ConsignmentCouponDiscount>  $couponDiscounts
     * @param  list<string>  $lineItemIds
     */
    public function __construct(
        public string $id,
        public ?CheckoutAddress $shippingAddress,
        public array $availableShippingOptions,
        public ?ShippingOption $selectedShippingOption,
        public array $couponDiscounts,
        public float $shippingCost,
        public float $handlingCost,
        public array $lineItemIds,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $address = $data['shippingAddress'] ?? $data['address'] ?? null;

        return new self(
            id: (string) $data['id'],
            shippingAddress: ! empty($address) ? CheckoutAddress::fromArray($address) : null,
            availableShippingOptions: array_map(ShippingOption::fromArray(...), $data['availableShippingOptions'] ?? []),
            selectedShippingOption: ! empty($data['selectedShippingOption']) ? ShippingOption::fromArray($data['selectedShippingOption']) : null,
            couponDiscounts: array_map(ConsignmentCouponDiscount::fromArray(...), $data['couponDiscounts'] ?? []),
            shippingCost: (float) ($data['shippingCost'] ?? 0),
            handlingCost: (float) ($data['handlingCost'] ?? 0),
            lineItemIds: array_map(strval(...), $data['lineItemIds'] ?? []),
        );
    }
}
