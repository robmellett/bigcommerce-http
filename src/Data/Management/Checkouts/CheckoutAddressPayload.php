<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Checkouts;

use RobMellett\BigcommerceHttp\Data\Payload;

/**
 * Body for AddManagementCheckoutBillingAddressRequest and UpdateManagementCheckoutBillingAddressRequest,
 * and the address of a consignment.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/checkouts/checkout-billing-address
 */
readonly class CheckoutAddressPayload extends Payload
{
    /**
     * @param  string  $countryCode  ISO 3166-1 alpha-2, e.g. AU
     * @param  list<AddressCustomField>  $customFields
     */
    public function __construct(
        public string $email,
        public string $countryCode,
        public ?string $firstName = null,
        public ?string $lastName = null,
        public ?string $company = null,
        public ?string $address1 = null,
        public ?string $address2 = null,
        public ?string $city = null,
        public ?string $stateOrProvince = null,
        public ?string $stateOrProvinceCode = null,
        public ?string $postalCode = null,
        public ?string $phone = null,
        public array $customFields = [],
    ) {
    }

    public function toArray(): array
    {
        return $this->withoutEmptyValues([
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'email' => $this->email,
            'company' => $this->company,
            'address1' => $this->address1,
            'address2' => $this->address2,
            'city' => $this->city,
            'state_or_province' => $this->stateOrProvince,
            'state_or_province_code' => $this->stateOrProvinceCode,
            'country_code' => $this->countryCode,
            'postal_code' => $this->postalCode,
            'phone' => $this->phone,
            'custom_fields' => array_map(fn (AddressCustomField $field) => $field->toArray(), $this->customFields),
        ]);
    }
}
