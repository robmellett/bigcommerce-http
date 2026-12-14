<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Customers;

use RobMellett\BigcommerceHttp\Data\Payload;

/**
 * One customer for CreateCustomersRequest, which takes a list of them.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/customers#create-customers
 */
readonly class CreateCustomerPayload extends Payload
{
    /**
     * @param  list<CustomerAddressPayload>  $addresses
     * @param  list<CustomerAttributePayload>  $attributes
     * @param  list<float>  $storeCreditAmounts
     * @param  list<int>  $channelIds
     */
    public function __construct(
        public string $email,
        public string $firstName,
        public string $lastName,
        public ?string $company = null,
        public ?string $phone = null,
        public ?string $notes = null,
        public ?string $taxExemptCategory = null,
        public ?int $customerGroupId = null,
        public array $addresses = [],
        public array $attributes = [],
        public ?CustomerAuthenticationPayload $authentication = null,
        public ?bool $acceptsProductReviewAbandonedCartEmails = null,
        public array $storeCreditAmounts = [],
        public ?int $originChannelId = null,
        public array $channelIds = [],
    ) {
    }

    public function toArray(): array
    {
        return $this->withoutEmptyValues([
            'email' => $this->email,
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'company' => $this->company,
            'phone' => $this->phone,
            'notes' => $this->notes,
            'tax_exempt_category' => $this->taxExemptCategory,
            'customer_group_id' => $this->customerGroupId,
            'addresses' => array_map(fn (CustomerAddressPayload $address) => $address->toArray(), $this->addresses),
            'attributes' => array_map(fn (CustomerAttributePayload $attribute) => $attribute->toArray(), $this->attributes),
            'authentication' => $this->authentication?->toArray() ?: null,
            'accepts_product_review_abandoned_cart_emails' => $this->acceptsProductReviewAbandonedCartEmails,
            'store_credit_amounts' => array_map(fn (float $amount) => ['amount' => $amount], $this->storeCreditAmounts),
            'origin_channel_id' => $this->originChannelId,
            'channel_ids' => $this->channelIds,
        ]);
    }
}
