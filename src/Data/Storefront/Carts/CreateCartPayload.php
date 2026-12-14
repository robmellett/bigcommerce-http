<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Storefront\Carts;

use RobMellett\BigcommerceHttp\Data\Payload;

/**
 * Body for CreateCartRequest. At least one line item or gift certificate is required.
 *
 * @see https://developer.bigcommerce.com/docs/rest-storefront/carts#create-a-cart
 */
readonly class CreateCartPayload extends Payload
{
    /**
     * @param  list<CartLineItemPayload>  $lineItems
     * @param  list<CartGiftCertificatePayload>  $giftCertificates
     */
    public function __construct(
        public array $lineItems = [],
        public array $giftCertificates = [],
        public ?string $locale = null,
    ) {
    }

    public function toArray(): array
    {
        return $this->withoutEmptyValues([
            'lineItems' => array_map(fn (CartLineItemPayload $item) => $item->toArray(), $this->lineItems),
            'giftCertificates' => array_map(fn (CartGiftCertificatePayload $item) => $item->toArray(), $this->giftCertificates),
            'locale' => $this->locale,
        ]);
    }
}
