<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Storefront\Carts;

use RobMellett\BigcommerceHttp\Data\Payload;

/**
 * Body for UpdateCartLineItemRequest.
 *
 * @see https://developer.bigcommerce.com/docs/rest-storefront/carts/cart-items#update-cart-line-item
 */
readonly class UpdateCartLineItemPayload extends Payload
{
    public function __construct(
        public CartLineItemPayload $lineItem,
    ) {
    }

    public function toArray(): array
    {
        return [
            'lineItem' => $this->lineItem->toArray(),
        ];
    }
}
