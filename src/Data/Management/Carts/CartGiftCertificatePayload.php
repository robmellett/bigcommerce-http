<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Carts;

use RobMellett\BigcommerceHttp\Data\Payload;

readonly class CartGiftCertificatePayload extends Payload
{
    /**
     * @param  string  $theme  one of birthday.html, boy.html, celebration.html, christmas.html, general.html, girl.html
     */
    public function __construct(
        public string $name,
        public string $theme,
        public float $amount,
        public int $quantity,
        public GiftCertificateContact $sender,
        public GiftCertificateContact $recipient,
        public ?string $message = null,
    ) {
    }

    public function toArray(): array
    {
        return $this->withoutEmptyValues([
            'name' => $this->name,
            'theme' => $this->theme,
            'amount' => $this->amount,
            'quantity' => $this->quantity,
            'sender' => $this->sender->toArray(),
            'recipient' => $this->recipient->toArray(),
            'message' => $this->message,
        ]);
    }
}
