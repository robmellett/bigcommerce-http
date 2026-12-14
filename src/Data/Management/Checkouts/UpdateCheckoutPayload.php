<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Checkouts;

use RobMellett\BigcommerceHttp\Data\Payload;

/**
 * Body for UpdateManagementCheckoutRequest.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/checkouts#update-customer-message
 */
readonly class UpdateCheckoutPayload extends Payload
{
    public function __construct(
        public string $customerMessage,
    ) {
    }

    public function toArray(): array
    {
        return [
            'customer_message' => $this->customerMessage,
        ];
    }
}
