<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\ManagementV2\Orders;

use DateTimeImmutable;

/**
 * An Order from the Management API v2.
 *
 * Money fields are kept as the decimal strings BigCommerce returns (e.g. "10.0000") so no precision is lost.
 * Products and shipping addresses aren't embedded; fetch them with GetOrderProductsRequest and
 * GetOrderShippingAddressesRequest.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/orders#get-an-order
 */
readonly class Order
{
    public function __construct(
        public int $id,
        public int $customerId,
        public int $statusId,
        public string $status,
        public ?DateTimeImmutable $dateCreated,
        public ?DateTimeImmutable $dateModified,
        public ?DateTimeImmutable $dateShipped,
        public ?string $cartId,
        public string $subtotalExTax,
        public string $subtotalIncTax,
        public string $subtotalTax,
        public string $shippingCostExTax,
        public string $shippingCostIncTax,
        public string $shippingCostTax,
        public string $handlingCostExTax,
        public string $handlingCostIncTax,
        public string $handlingCostTax,
        public string $totalExTax,
        public string $totalIncTax,
        public string $discountAmount,
        public string $couponDiscount,
        public string $storeCreditAmount,
        public string $giftCertificateAmount,
        public string $refundedAmount,
        public int $itemsTotal,
        public int $itemsShipped,
        public ?string $currencyCode,
        public ?string $defaultCurrencyCode,
        public ?string $currencyExchangeRate,
        public ?string $paymentMethod,
        public ?string $paymentStatus,
        public OrderBillingAddress $billingAddress,
        public int $shippingAddressCount,
        public ?int $channelId,
        public ?string $externalSource,
        public ?string $externalId,
        public ?string $externalOrderId,
        public ?string $customerMessage,
        public ?string $staffNotes,
        public ?string $orderSource,
        public bool $orderIsDigital,
        public bool $isDeleted,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) $data['id'],
            customerId: (int) ($data['customer_id'] ?? 0),
            statusId: (int) ($data['status_id'] ?? 0),
            status: (string) ($data['status'] ?? ''),
            dateCreated: self::date($data['date_created'] ?? null),
            dateModified: self::date($data['date_modified'] ?? null),
            dateShipped: self::date($data['date_shipped'] ?? null),
            cartId: ($data['cart_id'] ?? '') !== '' ? (string) $data['cart_id'] : null,
            subtotalExTax: (string) ($data['subtotal_ex_tax'] ?? '0.0000'),
            subtotalIncTax: (string) ($data['subtotal_inc_tax'] ?? '0.0000'),
            subtotalTax: (string) ($data['subtotal_tax'] ?? '0.0000'),
            shippingCostExTax: (string) ($data['shipping_cost_ex_tax'] ?? '0.0000'),
            shippingCostIncTax: (string) ($data['shipping_cost_inc_tax'] ?? '0.0000'),
            shippingCostTax: (string) ($data['shipping_cost_tax'] ?? '0.0000'),
            handlingCostExTax: (string) ($data['handling_cost_ex_tax'] ?? '0.0000'),
            handlingCostIncTax: (string) ($data['handling_cost_inc_tax'] ?? '0.0000'),
            handlingCostTax: (string) ($data['handling_cost_tax'] ?? '0.0000'),
            totalExTax: (string) ($data['total_ex_tax'] ?? '0.0000'),
            totalIncTax: (string) ($data['total_inc_tax'] ?? '0.0000'),
            discountAmount: (string) ($data['discount_amount'] ?? '0.0000'),
            couponDiscount: (string) ($data['coupon_discount'] ?? '0.0000'),
            storeCreditAmount: (string) ($data['store_credit_amount'] ?? '0.0000'),
            giftCertificateAmount: (string) ($data['gift_certificate_amount'] ?? '0.0000'),
            refundedAmount: (string) ($data['refunded_amount'] ?? '0.0000'),
            itemsTotal: (int) ($data['items_total'] ?? 0),
            itemsShipped: (int) ($data['items_shipped'] ?? 0),
            currencyCode: $data['currency_code'] ?? null,
            defaultCurrencyCode: $data['default_currency_code'] ?? null,
            currencyExchangeRate: isset($data['currency_exchange_rate']) ? (string) $data['currency_exchange_rate'] : null,
            paymentMethod: $data['payment_method'] ?? null,
            paymentStatus: $data['payment_status'] ?? null,
            billingAddress: OrderBillingAddress::fromArray($data['billing_address'] ?? []),
            shippingAddressCount: (int) ($data['shipping_address_count'] ?? 0),
            channelId: isset($data['channel_id']) ? (int) $data['channel_id'] : null,
            externalSource: $data['external_source'] ?? null,
            externalId: isset($data['external_id']) ? (string) $data['external_id'] : null,
            externalOrderId: $data['external_order_id'] ?? null,
            customerMessage: $data['customer_message'] ?? null,
            staffNotes: $data['staff_notes'] ?? null,
            orderSource: $data['order_source'] ?? null,
            orderIsDigital: (bool) ($data['order_is_digital'] ?? false),
            isDeleted: (bool) ($data['is_deleted'] ?? false),
        );
    }

    /**
     * v2 dates are RFC 2822 strings; unset dates (e.g. date_shipped on an unshipped order) come back as "".
     */
    private static function date(mixed $value): ?DateTimeImmutable
    {
        return is_string($value) && $value !== '' ? new DateTimeImmutable($value) : null;
    }
}
