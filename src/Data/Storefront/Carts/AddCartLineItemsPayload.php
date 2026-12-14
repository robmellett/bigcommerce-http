<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Storefront\Carts;

use RobMellett\BigcommerceHttp\Data\Payload;

/**
 * Body for AddCartLineItemRequest.
 *
 * @see https://developer.bigcommerce.com/docs/rest-storefront/carts/cart-items#add-cart-line-items
 */
readonly class AddCartLineItemsPayload extends Payload
{
    /**
     * @param  list<CartLineItemPayload>  $lineItems
     * @param  list<CartGiftCertificatePayload>  $giftCertificates
     */
    public function __construct(
        public array $lineItems = [],
        public array $giftCertificates = [],
    ) {
    }

    public function toArray(): array
    {
        return $this->withoutEmptyValues([
            'lineItems' => array_map(fn (CartLineItemPayload $item) => $item->toArray(), $this->lineItems),
            'giftCertificates' => array_map(fn (CartGiftCertificatePayload $item) => $item->toArray(), $this->giftCertificates),
        ]);
    }
}
