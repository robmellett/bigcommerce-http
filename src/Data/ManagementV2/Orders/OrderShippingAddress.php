<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\ManagementV2\Orders;

/**
 * A shipping address (consignment destination) on a v2 Order. Money fields are decimal strings.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/orders/order-shipping-addresses
 */
readonly class OrderShippingAddress
{
    public function __construct(
        public int $id,
        public int $orderId,
        public ?string $firstName,
        public ?string $lastName,
        public ?string $company,
        public ?string $street1,
        public ?string $street2,
        public ?string $city,
        public ?string $state,
        public ?string $zip,
        public ?string $country,
        public ?string $countryIso2,
        public ?string $phone,
        public ?string $email,
        public ?string $shippingMethod,
        public int $itemsTotal,
        public int $itemsShipped,
        public string $costExTax,
        public string $costIncTax,
        public string $costTax,
        public string $handlingCostExTax,
        public string $handlingCostIncTax,
        public ?int $shippingZoneId,
        public ?string $shippingZoneName,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) $data['id'],
            orderId: (int) ($data['order_id'] ?? 0),
            firstName: $data['first_name'] ?? null,
            lastName: $data['last_name'] ?? null,
            company: $data['company'] ?? null,
            street1: $data['street_1'] ?? null,
            street2: $data['street_2'] ?? null,
            city: $data['city'] ?? null,
            state: $data['state'] ?? null,
            zip: isset($data['zip']) ? (string) $data['zip'] : null,
            country: $data['country'] ?? null,
            countryIso2: $data['country_iso2'] ?? null,
            phone: $data['phone'] ?? null,
            email: $data['email'] ?? null,
            shippingMethod: $data['shipping_method'] ?? null,
            itemsTotal: (int) ($data['items_total'] ?? 0),
            itemsShipped: (int) ($data['items_shipped'] ?? 0),
            costExTax: (string) ($data['cost_ex_tax'] ?? '0.0000'),
            costIncTax: (string) ($data['cost_inc_tax'] ?? '0.0000'),
            costTax: (string) ($data['cost_tax'] ?? '0.0000'),
            handlingCostExTax: (string) ($data['handling_cost_ex_tax'] ?? '0.0000'),
            handlingCostIncTax: (string) ($data['handling_cost_inc_tax'] ?? '0.0000'),
            shippingZoneId: isset($data['shipping_zone_id']) ? (int) $data['shipping_zone_id'] : null,
            shippingZoneName: $data['shipping_zone_name'] ?? null,
        );
    }
}
