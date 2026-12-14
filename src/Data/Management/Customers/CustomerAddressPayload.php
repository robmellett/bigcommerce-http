<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Customers;

use RobMellett\BigcommerceHttp\Data\Payload;

/**
 * A new customer address. Nested inside CreateCustomerPayload, leave $customerId empty; on its own
 * (CreateCustomersAddressesRequest) set $customerId to the customer the address belongs to.
 */
readonly class CustomerAddressPayload extends Payload
{
    /**
     * @param  string|null  $addressType  residential or commercial
     */
    public function __construct(
        public string $firstName,
        public string $lastName,
        public string $address1,
        public string $city,
        public string $countryCode,
        public ?string $stateOrProvince = null,
        public ?string $postalCode = null,
        public ?string $address2 = null,
        public ?string $company = null,
        public ?string $phone = null,
        public ?string $addressType = null,
        public ?int $customerId = null,
    ) {
    }

    public function toArray(): array
    {
        return $this->withoutEmptyValues([
            'customer_id' => $this->customerId,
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
