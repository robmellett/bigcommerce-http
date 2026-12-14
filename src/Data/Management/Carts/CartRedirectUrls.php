<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Carts;

/**
 * Returned when a cart is requested with `include=redirect_urls`, or from CreateCartRedirectUrlsRequest.
 */
readonly class CartRedirectUrls
{
    public function __construct(
        public string $cartUrl,
        public string $checkoutUrl,
        public ?string $embeddedCheckoutUrl,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            cartUrl: (string) $data['cart_url'],
            checkoutUrl: (string) $data['checkout_url'],
            embeddedCheckoutUrl: $data['embedded_checkout_url'] ?? null,
        );
    }
}
