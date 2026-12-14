<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Checkouts;

/**
 * A billing or consignment (shipping) address as returned on a Checkout.
 */
readonly class CheckoutAddress
{
    /**
     * @param  list<AddressCustomField>  $customFields
     */
    public function __construct(
        public ?string $id,
        public ?string $firstName,
        public ?string $lastName,
        public ?string $email,
        public ?string $company,
        public ?string $address1,
        public ?string $address2,
        public ?string $city,
        public ?string $stateOrProvince,
        public ?string $stateOrProvinceCode,
        public string $countryCode,
        public ?string $postalCode,
        public ?string $phone,
        public array $customFields,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $string = fn (string $key): ?string => ($data[$key] ?? '') !== '' ? (string) $data[$key] : null;

        return new self(
            id: $string('id'),
            firstName: $string('first_name'),
            lastName: $string('last_name'),
            email: $string('email'),
            company: $string('company'),
            address1: $string('address1'),
            address2: $string('address2'),
            city: $string('city'),
            stateOrProvince: $string('state_or_province'),
            stateOrProvinceCode: $string('state_or_province_code'),
            countryCode: (string) ($data['country_code'] ?? ''),
            postalCode: $string('postal_code'),
            phone: $string('phone'),
            customFields: array_map(AddressCustomField::fromArray(...), $data['custom_fields'] ?? []),
        );
    }
}
