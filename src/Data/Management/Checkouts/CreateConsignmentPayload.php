<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Checkouts;

use RobMellett\BigcommerceHttp\Data\Payload;

/**
 * One consignment in the body of CreateManagementCheckoutConsignmentsRequest, which takes a list of them.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/checkouts/checkout-consignments#create-checkout-consignments
 */
readonly class CreateConsignmentPayload extends Payload
{
    /**
     * @param  list<ConsignmentLineItemPayload>  $lineItems
     */
    public function __construct(
        public CheckoutAddressPayload $address,
        public array $lineItems,
        public ?int $pickupMethodId = null,
    ) {
    }

    public function toArray(): array
    {
        return $this->withoutEmptyValues([
            'address' => $this->address->toArray(),
            'line_items' => array_map(fn (ConsignmentLineItemPayload $item) => $item->toArray(), $this->lineItems),
            'pickup_option' => $this->pickupMethodId !== null ? ['pickup_method_id' => $this->pickupMethodId] : null,
        ]);
    }
}
