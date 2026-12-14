<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Carts;

use RobMellett\BigcommerceHttp\Data\Payload;

/**
 * Body for CreateManagementCartRequest. At least one line item, custom item or gift certificate is required.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/carts#create-a-cart
 */
readonly class CreateCartPayload extends Payload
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
        public ?int $customerId = null,
        public ?int $channelId = null,
        public ?string $currencyCode = null,
        public ?string $locale = null,
    ) {
    }

    public function toArray(): array
    {
        return $this->withoutEmptyValues([
            'customer_id' => $this->customerId,
            'line_items' => array_map(fn (CartLineItemPayload $item) => $item->toArray(), $this->lineItems),
            'custom_items' => array_map(fn (CartCustomItemPayload $item) => $item->toArray(), $this->customItems),
            'gift_certificates' => array_map(fn (CartGiftCertificatePayload $item) => $item->toArray(), $this->giftCertificates),
            'channel_id' => $this->channelId,
            'currency' => $this->currencyCode !== null ? ['code' => $this->currencyCode] : null,
            'locale' => $this->locale,
        ]);
    }
}
