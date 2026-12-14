<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\ManagementV2\Orders;

use RobMellett\BigcommerceHttp\Data\Payload;

/**
 * Body for the v2 CreateOrderRequest. Order-level money overrides are decimal strings, as the API expects.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/orders#create-an-order
 */
readonly class CreateOrderPayload extends Payload
{
    /**
     * @param  list<OrderProductPayload>  $products
     * @param  list<OrderShippingAddressPayload>  $shippingAddresses
     * @param  int  $customerId  0 for a guest order
     * @param  string|null  $paymentMethod  e.g. Credit Card, Cash, Test Payment Gateway, Manual
     */
    public function __construct(
        public OrderAddressPayload $billingAddress,
        public array $products,
        public array $shippingAddresses = [],
        public int $customerId = 0,
        public ?int $statusId = null,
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
        public ?string $defaultCurrencyCode = null,
        public ?string $customerLocale = null,
        public ?bool $orderIsDigital = null,
    ) {
    }

    public function toArray(): array
    {
        return $this->withoutEmptyValues([
            'customer_id' => $this->customerId,
            'status_id' => $this->statusId,
            'billing_address' => $this->billingAddress->toArray(),
            'shipping_addresses' => array_map(fn (OrderShippingAddressPayload $address) => $address->toArray(), $this->shippingAddresses),
            'products' => array_map(fn (OrderProductPayload $product) => $product->toArray(), $this->products),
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
            'default_currency_code' => $this->defaultCurrencyCode,
            'customer_locale' => $this->customerLocale,
            'order_is_digital' => $this->orderIsDigital,
        ]);
    }
}
