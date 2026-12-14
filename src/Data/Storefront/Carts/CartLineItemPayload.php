<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Storefront\Carts;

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
    ) {
    }

    public function toArray(): array
    {
        return $this->withoutEmptyValues([
            'quantity' => $this->quantity,
            'productId' => $this->productId,
            'variantId' => $this->variantId,
            'optionSelections' => array_map(fn (CartOptionSelection $selection) => $selection->toArray(), $this->optionSelections),
        ]);
    }
}
