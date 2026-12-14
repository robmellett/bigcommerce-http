<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\ManagementV2\Orders;

/**
 * A line item on a v2 Order. Money fields are decimal strings. Custom products have a product_id of 0.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/orders/order-products
 */
readonly class OrderProduct
{
    /**
     * @param  list<OrderProductOption>  $productOptions
     */
    public function __construct(
        public int $id,
        public int $orderId,
        public int $productId,
        public ?int $variantId,
        public ?int $orderAddressId,
        public string $name,
        public ?string $sku,
        public ?string $type,
        public int $quantity,
        public string $basePrice,
        public string $priceExTax,
        public string $priceIncTax,
        public string $priceTax,
        public string $baseTotal,
        public string $totalExTax,
        public string $totalIncTax,
        public string $totalTax,
        public int $quantityShipped,
        public bool $isRefunded,
        public int $quantityRefunded,
        public string $refundedAmount,
        public array $productOptions,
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
            productId: (int) ($data['product_id'] ?? 0),
            variantId: isset($data['variant_id']) ? (int) $data['variant_id'] : null,
            orderAddressId: isset($data['order_address_id']) ? (int) $data['order_address_id'] : null,
            name: (string) ($data['name'] ?? ''),
            sku: $data['sku'] ?? null,
            type: $data['type'] ?? null,
            quantity: (int) ($data['quantity'] ?? 0),
            basePrice: (string) ($data['base_price'] ?? '0.0000'),
            priceExTax: (string) ($data['price_ex_tax'] ?? '0.0000'),
            priceIncTax: (string) ($data['price_inc_tax'] ?? '0.0000'),
            priceTax: (string) ($data['price_tax'] ?? '0.0000'),
            baseTotal: (string) ($data['base_total'] ?? '0.0000'),
            totalExTax: (string) ($data['total_ex_tax'] ?? '0.0000'),
            totalIncTax: (string) ($data['total_inc_tax'] ?? '0.0000'),
            totalTax: (string) ($data['total_tax'] ?? '0.0000'),
            quantityShipped: (int) ($data['quantity_shipped'] ?? 0),
            isRefunded: (bool) ($data['is_refunded'] ?? false),
            quantityRefunded: (int) ($data['quantity_refunded'] ?? 0),
            refundedAmount: (string) ($data['refunded_amount'] ?? '0.0000'),
            productOptions: array_map(OrderProductOption::fromArray(...), $data['product_options'] ?? []),
        );
    }
}
