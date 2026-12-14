<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Customers;

use DateTimeImmutable;

/**
 * Addresses, attributes and store credit are only present when requested with `include` (e.g. `include=addresses,storecredit`).
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/customers
 */
readonly class Customer
{
    /**
     * @param  list<CustomerAddress>  $addresses
     * @param  list<CustomerAttribute>  $attributes
     * @param  list<float>  $storeCreditAmounts
     * @param  list<int>  $channelIds
     */
    public function __construct(
        public int $id,
        public string $email,
        public string $firstName,
        public string $lastName,
        public ?string $company,
        public ?string $phone,
        public ?string $notes,
        public ?string $registrationIpAddress,
        public ?string $taxExemptCategory,
        public int $customerGroupId,
        public bool $acceptsProductReviewAbandonedCartEmails,
        public bool $forcePasswordReset,
        public ?int $originChannelId,
        public array $channelIds,
        public int $addressCount,
        public int $attributeCount,
        public array $addresses,
        public array $attributes,
        public array $storeCreditAmounts,
        public ?DateTimeImmutable $dateCreated,
        public ?DateTimeImmutable $dateModified,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) $data['id'],
            email: (string) ($data['email'] ?? ''),
            firstName: (string) ($data['first_name'] ?? ''),
            lastName: (string) ($data['last_name'] ?? ''),
            company: $data['company'] ?? null,
            phone: $data['phone'] ?? null,
            notes: $data['notes'] ?? null,
            registrationIpAddress: $data['registration_ip_address'] ?? null,
            taxExemptCategory: $data['tax_exempt_category'] ?? null,
            customerGroupId: (int) ($data['customer_group_id'] ?? 0),
            acceptsProductReviewAbandonedCartEmails: (bool) ($data['accepts_product_review_abandoned_cart_emails'] ?? false),
            forcePasswordReset: (bool) ($data['authentication']['force_password_reset'] ?? false),
            originChannelId: isset($data['origin_channel_id']) ? (int) $data['origin_channel_id'] : null,
            channelIds: array_map(intval(...), $data['channel_ids'] ?? []),
            addressCount: (int) ($data['address_count'] ?? 0),
            attributeCount: (int) ($data['attribute_count'] ?? 0),
            addresses: array_map(CustomerAddress::fromArray(...), $data['addresses'] ?? []),
            attributes: array_map(CustomerAttribute::fromArray(...), $data['attributes'] ?? []),
            storeCreditAmounts: array_map(fn (array $credit): float => (float) ($credit['amount'] ?? 0), $data['store_credit_amounts'] ?? []),
            dateCreated: isset($data['date_created']) ? new DateTimeImmutable($data['date_created']) : null,
            dateModified: isset($data['date_modified']) ? new DateTimeImmutable($data['date_modified']) : null,
        );
    }

    public function fullName(): string
    {
        return trim("{$this->firstName} {$this->lastName}");
    }
}
