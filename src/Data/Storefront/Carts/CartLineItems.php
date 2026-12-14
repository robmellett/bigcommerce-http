<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Storefront\Carts;

readonly class CartLineItems
{
    /**
     * @param  list<CartLineItem>  $physicalItems
     * @param  list<CartLineItem>  $digitalItems
     * @param  list<CartGiftCertificate>  $giftCertificates
     * @param  list<CartCustomItem>  $customItems
     */
    public function __construct(
        public array $physicalItems,
        public array $digitalItems,
        public array $giftCertificates,
        public array $customItems,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            physicalItems: array_map(CartLineItem::fromArray(...), $data['physicalItems'] ?? []),
            digitalItems: array_map(CartLineItem::fromArray(...), $data['digitalItems'] ?? []),
            giftCertificates: array_map(CartGiftCertificate::fromArray(...), $data['giftCertificates'] ?? []),
            customItems: array_map(CartCustomItem::fromArray(...), $data['customItems'] ?? []),
        );
    }

    /**
     * Physical and digital product line items, which are the items consignments are built from.
     *
     * @return list<CartLineItem>
     */
    public function productItems(): array
    {
        return [...$this->physicalItems, ...$this->digitalItems];
    }
}
