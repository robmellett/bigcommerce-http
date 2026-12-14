<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Storefront\Checkouts;

use RobMellett\BigcommerceHttp\Data\Payload;

/**
 * Body for UpdateCheckoutConsignmentRequest. Send a new address and/or line items, or just a shippingOptionId to
 * select one of the consignment's available shipping options.
 *
 * @see https://developer.bigcommerce.com/docs/rest-storefront/checkouts/checkout-consignments#update-a-consignment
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

    public function toArray(): array
    {
        return $this->withoutEmptyValues([
            'address' => $this->address?->toArray(),
            'lineItems' => array_map(fn (ConsignmentLineItemPayload $item) => $item->toArray(), $this->lineItems),
            'shippingOptionId' => $this->shippingOptionId,
            'pickupOption' => $this->pickupMethodId !== null ? ['pickupMethodId' => $this->pickupMethodId] : null,
        ]);
    }
}
