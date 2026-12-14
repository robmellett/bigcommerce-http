<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Carts;

use RobMellett\BigcommerceHttp\Data\Payload;

/**
 * A product to add to a cart, identified by its variant or by its product and option selections.
 */
readonly class CartLineItemPayload extends Payload
{
    /**
     * @param  list<CartOptionSelection>  $optionSelections
     */
    public function __construct(
        public int $quantity,
        public int $productId,
        public ?int $variantId = null,
        public array $optionSelections = [],
        public ?float $listPrice = null,
        public ?string $name = null,
    ) {
    }

    public function toArray(): array
    {
        return $this->withoutEmptyValues([
            'quantity' => $this->quantity,
            'product_id' => $this->productId,
            'variant_id' => $this->variantId,
            'option_selections' => array_map(fn (CartOptionSelection $selection) => $selection->toArray(), $this->optionSelections),
            'list_price' => $this->listPrice,
            'name' => $this->name,
        ]);
    }
}
