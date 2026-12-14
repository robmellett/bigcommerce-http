<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Customers;

use RobMellett\BigcommerceHttp\Data\Payload;

/**
 * Changes to an existing customer address, for UpdateCustomersAddressesRequest. Only the fields given are sent.
 */
readonly class UpdateCustomerAddressPayload extends Payload
{
    /**
     * @param  string|null  $addressType  residential or commercial
     */
    public function __construct(
        public int $id,
        public ?string $firstName = null,
        public ?string $lastName = null,
        public ?string $address1 = null,
        public ?string $city = null,
        public ?string $countryCode = null,
        public ?string $stateOrProvince = null,
        public ?string $postalCode = null,
        public ?string $address2 = null,
        public ?string $company = null,
        public ?string $phone = null,
        public ?string $addressType = null,
    ) {
    }

    public function toArray(): array
    {
        return $this->withoutEmptyValues([
            'id' => $this->id,
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'company' => $this->company,
            'address1' => $this->address1,
            'address2' => $this->address2,
            'city' => $this->city,
            'state_or_province' => $this->stateOrProvince,
            'postal_code' => $this->postalCode,
            'country_code' => $this->countryCode,
            'phone' => $this->phone,
            'address_type' => $this->addressType,
        ]);
    }
}
