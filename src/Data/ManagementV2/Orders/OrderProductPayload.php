<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\ManagementV2\Orders;

use RobMellett\BigcommerceHttp\Data\Payload;

/**
 * A product line on a v2 Order: either a catalog product (product_id plus option selections or a variant)
 * or a custom product that isn't in the catalog (name, prices and quantity).
 */
readonly class OrderProductPayload extends Payload
{
    /**
     * @param  list<OrderProductOptionPayload>  $productOptions
     */
    public function __construct(
        public int $quantity,
        public ?int $productId = null,
        public ?int $variantId = null,
        public array $productOptions = [],
        public ?string $name = null,
        public ?float $priceIncTax = null,
        public ?float $priceExTax = null,
        public ?string $sku = null,
        public ?string $upc = null,
    ) {
    }

    /**
     * A product from the catalog. Prices default to the catalog price unless overridden.
     *
     * @param  list<OrderProductOptionPayload>  $productOptions
     */
    public static function catalog(
        int $productId,
        int $quantity,
        array $productOptions = [],
        ?int $variantId = null,
        ?float $priceIncTax = null,
        ?float $priceExTax = null,
    ): self {
        return new self(
            quantity: $quantity,
            productId: $productId,
            variantId: $variantId,
            productOptions: $productOptions,
            priceIncTax: $priceIncTax,
            priceExTax: $priceExTax,
        );
    }

    /**
     * A product that isn't in the catalog.
     */
    public static function custom(
        string $name,
        int $quantity,
        float $priceIncTax,
        float $priceExTax,
        ?string $sku = null,
        ?string $upc = null,
    ): self {
        return new self(
            quantity: $quantity,
            name: $name,
            priceIncTax: $priceIncTax,
            priceExTax: $priceExTax,
            sku: $sku,
            upc: $upc,
        );
    }

    public function toArray(): array
    {
        return $this->withoutEmptyValues([
            'product_id' => $this->productId,
            'variant_id' => $this->variantId,
            'name' => $this->name,
            'quantity' => $this->quantity,
            'product_options' => array_map(fn (OrderProductOptionPayload $option) => $option->toArray(), $this->productOptions),
            'price_inc_tax' => $this->priceIncTax,
            'price_ex_tax' => $this->priceExTax,
            'sku' => $this->sku,
            'upc' => $this->upc,
        ]);
    }
}
