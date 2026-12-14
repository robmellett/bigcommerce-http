<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Storefront\Checkouts;

/**
 * A checkout billing address or consignment shipping address.
 */
readonly class CheckoutAddress
{
    /**
     * @param  list<CheckoutCustomField>  $customFields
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
        return new self(
            id: isset($data['id']) ? (string) $data['id'] : null,
            firstName: $data['firstName'] ?? null,
            lastName: $data['lastName'] ?? null,
            email: $data['email'] ?? null,
            company: $data['company'] ?? null,
            address1: $data['address1'] ?? null,
            address2: $data['address2'] ?? null,
            city: $data['city'] ?? null,
            stateOrProvince: $data['stateOrProvince'] ?? null,
            stateOrProvinceCode: $data['stateOrProvinceCode'] ?? null,
            countryCode: (string) ($data['countryCode'] ?? ''),
            postalCode: isset($data['postalCode']) ? (string) $data['postalCode'] : null,
            phone: $data['phone'] ?? null,
            customFields: array_map(CheckoutCustomField::fromArray(...), $data['customFields'] ?? []),
        );
    }
}
