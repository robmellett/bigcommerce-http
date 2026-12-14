<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\ManagementV2\Orders;

use RobMellett\BigcommerceHttp\Data\Payload;

/**
 * Body for the v2 UpdateOrderRequest. Only the fields you set are sent. Order-level money overrides are decimal strings.
 * To change line items or shipping addresses, pass an array payload instead (those need the existing item IDs).
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/orders#update-an-order
 */
readonly class UpdateOrderPayload extends Payload
{
    public function __construct(
        public ?int $statusId = null,
        public ?int $customerId = null,
        public ?OrderAddressPayload $billingAddress = null,
        public ?int $channelId = null,
        public ?string $customerMessage = null,
        public ?string $staffNotes = null,
        public ?string $paymentMethod = null,
        public ?string $externalSource = null,
        public ?string $externalOrderId = null,
        public ?string $discountAmount = null,
        public ?string $shippingCostIncTax = null,
        public ?string $shippingCostExTax = null,
        public ?string $handlingCostIncTax = null,
        public ?string $handlingCostExTax = null,
        public ?string $customerLocale = null,
    ) {
    }

    public function toArray(): array
    {
        return $this->withoutEmptyValues([
            'status_id' => $this->statusId,
            'customer_id' => $this->customerId,
            'billing_address' => $this->billingAddress?->toArray(),
            'channel_id' => $this->channelId,
            'customer_message' => $this->customerMessage,
            'staff_notes' => $this->staffNotes,
            'payment_method' => $this->paymentMethod,
            'external_source' => $this->externalSource,
            'external_order_id' => $this->externalOrderId,
            'discount_amount' => $this->discountAmount,
            'shipping_cost_inc_tax' => $this->shippingCostIncTax,
            'shipping_cost_ex_tax' => $this->shippingCostExTax,
            'handling_cost_inc_tax' => $this->handlingCostIncTax,
            'handling_cost_ex_tax' => $this->handlingCostExTax,
            'customer_locale' => $this->customerLocale,
        ]);
    }
}
