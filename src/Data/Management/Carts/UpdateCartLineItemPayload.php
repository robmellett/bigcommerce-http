<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Carts;

use RobMellett\BigcommerceHttp\Data\Payload;

/**
 * Body for UpdateManagementCartLineItemRequest.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/carts/items#update-cart-line-item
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
            'line_item' => $this->lineItem->toArray(),
        ];
    }
}
