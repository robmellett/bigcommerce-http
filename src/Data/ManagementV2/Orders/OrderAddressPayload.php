<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\ManagementV2\Orders;

use RobMellett\BigcommerceHttp\Data\Payload;

/**
 * The billing address sent when creating or updating a v2 Order.
 */
readonly class OrderAddressPayload extends Payload
{
    public function __construct(
        public ?string $firstName = null,
        public ?string $lastName = null,
        public ?string $street1 = null,
        public ?string $city = null,
        public ?string $state = null,
        public ?string $zip = null,
        public ?string $countryIso2 = null,
        public ?string $email = null,
        public ?string $phone = null,
        public ?string $company = null,
        public ?string $street2 = null,
        public ?string $country = null,
    ) {
    }

    public function toArray(): array
    {
        return $this->withoutEmptyValues([
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'company' => $this->company,
            'street_1' => $this->street1,
            'street_2' => $this->street2,
            'city' => $this->city,
            'state' => $this->state,
            'zip' => $this->zip,
            'country' => $this->country,
            'country_iso2' => $this->countryIso2,
            'phone' => $this->phone,
            'email' => $this->email,
        ]);
    }
}
