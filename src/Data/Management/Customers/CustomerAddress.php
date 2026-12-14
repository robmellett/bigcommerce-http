<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Customers;

readonly class CustomerAddress
{
    public function __construct(
        public int $id,
        public int $customerId,
        public string $firstName,
        public string $lastName,
        public ?string $company,
        public string $address1,
        public ?string $address2,
        public string $city,
        public ?string $stateOrProvince,
        public ?string $postalCode,
        public ?string $country,
        public string $countryCode,
        public ?string $phone,
        public ?string $addressType,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) $data['id'],
            customerId: (int) ($data['customer_id'] ?? 0),
            firstName: (string) ($data['first_name'] ?? ''),
            lastName: (string) ($data['last_name'] ?? ''),
            company: $data['company'] ?? null,
            address1: (string) ($data['address1'] ?? ''),
            address2: $data['address2'] ?? null,
            city: (string) ($data['city'] ?? ''),
            stateOrProvince: $data['state_or_province'] ?? null,
            postalCode: $data['postal_code'] ?? null,
            country: $data['country'] ?? null,
            countryCode: (string) ($data['country_code'] ?? ''),
            phone: $data['phone'] ?? null,
            addressType: $data['address_type'] ?? null,
        );
    }
}
