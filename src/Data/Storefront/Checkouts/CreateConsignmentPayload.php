<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Storefront\Checkouts;

use RobMellett\BigcommerceHttp\Data\Payload;

/**
 * One consignment for CreateCheckoutConsignmentRequest: line items plus either a shipping address or a pickup method.
 *
 * @see https://developer.bigcommerce.com/docs/rest-storefront/checkouts/checkout-consignments#create-a-consignment
 */
readonly class CreateConsignmentPayload extends Payload
{
    /**
     * @param  list<ConsignmentLineItemPayload>  $lineItems
     */
    public function __construct(
        public array $lineItems,
        public ?CheckoutAddressPayload $address = null,
        public ?int $pickupMethodId = null,
        public ?string $shippingOptionId = null,
    ) {
    }

    public function toArray(): array
    {
        return $this->withoutEmptyValues([
            'address' => $this->address?->toArray(),
            'lineItems' => array_map(fn (ConsignmentLineItemPayload $item) => $item->toArray(), $this->lineItems),
            'pickupOption' => $this->pickupMethodId !== null ? ['pickupMethodId' => $this->pickupMethodId] : null,
            'shippingOptionId' => $this->shippingOptionId,
        ]);
    }
}
