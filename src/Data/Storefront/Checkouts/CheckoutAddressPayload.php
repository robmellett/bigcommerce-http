<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Storefront\Checkouts;

use RobMellett\BigcommerceHttp\Data\Payload;

/**
 * Body for AddCheckoutBillingAddressRequest and UpdateCheckoutBillingAddressRequest, and the shipping address of a consignment.
 *
 * @see https://developer.bigcommerce.com/docs/rest-storefront/checkouts/checkout-billing-address
 */
readonly class CheckoutAddressPayload extends Payload
{
    /**
     * @param  list<CheckoutCustomField>  $customFields
     * @param  bool|null  $shouldSaveAddress  consignment addresses only: save the address to the signed-in customer's address book
     */
    public function __construct(
        public string $countryCode,
        public ?string $firstName = null,
        public ?string $lastName = null,
        public ?string $email = null,
        public ?string $company = null,
        public ?string $address1 = null,
        public ?string $address2 = null,
        public ?string $city = null,
        public ?string $stateOrProvince = null,
        public ?string $stateOrProvinceCode = null,
        public ?string $postalCode = null,
        public ?string $phone = null,
        public array $customFields = [],
        public ?bool $shouldSaveAddress = null,
    ) {
    }

    public function toArray(): array
    {
        return $this->withoutEmptyValues([
            'firstName' => $this->firstName,
            'lastName' => $this->lastName,
            'email' => $this->email,
            'company' => $this->company,
            'address1' => $this->address1,
            'address2' => $this->address2,
            'city' => $this->city,
            'stateOrProvince' => $this->stateOrProvince,
            'stateOrProvinceCode' => $this->stateOrProvinceCode,
            'countryCode' => $this->countryCode,
            'postalCode' => $this->postalCode,
            'phone' => $this->phone,
            'customFields' => array_map(fn (CheckoutCustomField $field) => $field->toArray(), $this->customFields),
            'shouldSaveAddress' => $this->shouldSaveAddress,
        ]);
    }
}
