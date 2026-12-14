<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\ManagementV2\Orders;

readonly class OrderBillingAddress
{
    public function __construct(
        public ?string $firstName,
        public ?string $lastName,
        public ?string $company,
        public ?string $street1,
        public ?string $street2,
        public ?string $city,
        public ?string $state,
        public ?string $zip,
        public ?string $country,
        public ?string $countryIso2,
        public ?string $phone,
        public ?string $email,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            firstName: $data['first_name'] ?? null,
            lastName: $data['last_name'] ?? null,
            company: $data['company'] ?? null,
            street1: $data['street_1'] ?? null,
            street2: $data['street_2'] ?? null,
            city: $data['city'] ?? null,
            state: $data['state'] ?? null,
            zip: isset($data['zip']) ? (string) $data['zip'] : null,
            country: $data['country'] ?? null,
            countryIso2: $data['country_iso2'] ?? null,
            phone: $data['phone'] ?? null,
            email: $data['email'] ?? null,
        );
    }
}
