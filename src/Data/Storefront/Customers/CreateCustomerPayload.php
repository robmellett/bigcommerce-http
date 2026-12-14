<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Storefront\Customers;

use RobMellett\BigcommerceHttp\Data\Payload;

/**
 * Body for the Storefront CreateCustomerRequest. BigCommerce answers with 204 No Content, so there is no response object.
 *
 * @see https://developer.bigcommerce.com/docs/rest-storefront/customers#create-a-customer
 */
readonly class CreateCustomerPayload extends Payload
{
    /**
     * @param  list<CustomerCustomField>  $customFields
     */
    public function __construct(
        public string $firstName,
        public string $lastName,
        public string $email,
        public string $password,
        public ?bool $acceptsMarketingEmails = null,
        public array $customFields = [],
    ) {
    }

    public function toArray(): array
    {
        return $this->withoutEmptyValues([
            'firstName' => $this->firstName,
            'lastName' => $this->lastName,
            'email' => $this->email,
            'password' => $this->password,
            'acceptsMarketingEmails' => $this->acceptsMarketingEmails,
            'customFields' => array_map(fn (CustomerCustomField $field) => $field->toArray(), $this->customFields),
        ]);
    }
}
