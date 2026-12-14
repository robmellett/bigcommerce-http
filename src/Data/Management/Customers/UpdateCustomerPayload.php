<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Customers;

use RobMellett\BigcommerceHttp\Data\Payload;

/**
 * Changes to one existing customer for UpdateCustomersRequest, which takes a list of them. Only the fields given are sent.
 * Addresses and attributes are updated through their own endpoints.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/customers#update-customers
 */
readonly class UpdateCustomerPayload extends Payload
{
    /**
     * @param  list<float>|null  $storeCreditAmounts
     * @param  list<int>|null  $channelIds
     */
    public function __construct(
        public int $id,
        public ?string $email = null,
        public ?string $firstName = null,
        public ?string $lastName = null,
        public ?string $company = null,
        public ?string $phone = null,
        public ?string $notes = null,
        public ?string $taxExemptCategory = null,
        public ?int $customerGroupId = null,
        public ?CustomerAuthenticationPayload $authentication = null,
        public ?bool $acceptsProductReviewAbandonedCartEmails = null,
        public ?array $storeCreditAmounts = null,
        public ?int $originChannelId = null,
        public ?array $channelIds = null,
    ) {
    }

    public function toArray(): array
    {
        return array_filter([
            'id' => $this->id,
            'email' => $this->email,
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'company' => $this->company,
            'phone' => $this->phone,
            'notes' => $this->notes,
            'tax_exempt_category' => $this->taxExemptCategory,
            'customer_group_id' => $this->customerGroupId,
            'authentication' => $this->authentication?->toArray() ?: null,
            'accepts_product_review_abandoned_cart_emails' => $this->acceptsProductReviewAbandonedCartEmails,
            'store_credit_amounts' => $this->storeCreditAmounts !== null
                ? array_map(fn (float $amount) => ['amount' => $amount], $this->storeCreditAmounts)
                : null,
            'origin_channel_id' => $this->originChannelId,
            'channel_ids' => $this->channelIds,
        ], fn (mixed $value): bool => $value !== null);
    }
}
