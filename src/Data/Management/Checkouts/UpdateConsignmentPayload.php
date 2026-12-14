<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Checkouts;

use RobMellett\BigcommerceHttp\Data\Payload;

/**
 * Body for UpdateManagementCheckoutConsignmentRequest. BigCommerce expects either a new address and
 * line items, or a shipping option (or pickup option) to select, in a single request, not both.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/checkouts/checkout-consignments#update-checkout-consignment
 */
readonly class UpdateConsignmentPayload extends Payload
{
    /**
     * @param  list<ConsignmentLineItemPayload>  $lineItems
     */
    public function __construct(
        public ?CheckoutAddressPayload $address = null,
        public array $lineItems = [],
        public ?string $shippingOptionId = null,
        public ?int $pickupMethodId = null,
    ) {
    }

    public static function selectShippingOption(string $shippingOptionId): self
    {
        return new self(shippingOptionId: $shippingOptionId);
    }

    public function toArray(): array
    {
        return $this->withoutEmptyValues([
            'address' => $this->address?->toArray(),
            'line_items' => array_map(fn (ConsignmentLineItemPayload $item) => $item->toArray(), $this->lineItems),
            'shipping_option_id' => $this->shippingOptionId,
            'pickup_option' => $this->pickupMethodId !== null ? ['pickup_method_id' => $this->pickupMethodId] : null,
        ]);
    }
}
