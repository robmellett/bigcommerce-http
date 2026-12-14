<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Customers;

use RobMellett\BigcommerceHttp\Data\Payload;

readonly class CustomerAuthenticationPayload extends Payload
{
    public function __construct(
        public ?string $newPassword = null,
        public ?bool $forcePasswordReset = null,
    ) {
    }

    public function toArray(): array
    {
        return $this->withoutEmptyValues([
            'force_password_reset' => $this->forcePasswordReset,
            'new_password' => $this->newPassword,
        ]);
    }
}
