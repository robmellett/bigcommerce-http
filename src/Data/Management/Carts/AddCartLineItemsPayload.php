<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Carts;

use RobMellett\BigcommerceHttp\Data\Payload;

/**
 * Body for AddManagementCartLineItemsRequest.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/carts/items#add-cart-line-items
 */
readonly class AddCartLineItemsPayload extends Payload
{
    /**
     * @param  list<CartLineItemPayload>  $lineItems
     * @param  list<CartCustomItemPayload>  $customItems
     * @param  list<CartGiftCertificatePayload>  $giftCertificates
     */
    public function __construct(
        public array $lineItems = [],
        public array $customItems = [],
        public array $giftCertificates = [],
    ) {
    }

    public function toArray(): array
    {
        return $this->withoutEmptyValues([
            'line_items' => array_map(fn (CartLineItemPayload $item) => $item->toArray(), $this->lineItems),
            'custom_items' => array_map(fn (CartCustomItemPayload $item) => $item->toArray(), $this->customItems),
            'gift_certificates' => array_map(fn (CartGiftCertificatePayload $item) => $item->toArray(), $this->giftCertificates),
        ]);
    }
}
