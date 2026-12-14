<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Tests\Data\Storefront;

use RobMellett\BigcommerceHttp\Connectors\StorefrontApiConnector;
use RobMellett\BigcommerceHttp\Data\Storefront\Customers\CreateCustomerPayload;
use RobMellett\BigcommerceHttp\Data\Storefront\Customers\CustomerCustomField;
use RobMellett\BigcommerceHttp\Requests\Storefront\Customers\CreateCustomerRequest;
use RobMellett\BigcommerceHttp\Tests\TestCase;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

class CustomerDataTest extends TestCase
{
    public function test_it_sends_a_create_customer_payload_as_the_request_body(): void
    {
        $mockClient = new MockClient(['*' => MockResponse::make('', 204)]);
        $connector = new StorefrontApiConnector(storeDomain: 'store.example.com');
        $connector->withMockClient($mockClient);

        $connector->send(new CreateCustomerRequest(new CreateCustomerPayload(
            firstName: 'Jane',
            lastName: 'Doe',
            email: 'jane@example.com',
            password: 'SecurePassword123!',
            acceptsMarketingEmails: true,
            customFields: [
                new CustomerCustomField('field_25', 'Referral'),
                new CustomerCustomField('field_26', ['Email', 'SMS']),
            ],
        )));

        $this->assertSame([
            'firstName' => 'Jane',
            'lastName' => 'Doe',
            'email' => 'jane@example.com',
            'password' => 'SecurePassword123!',
            'acceptsMarketingEmails' => true,
            'customFields' => [
                ['fieldId' => 'field_25', 'fieldValue' => 'Referral'],
                ['fieldId' => 'field_26', 'fieldValue' => ['Email', 'SMS']],
            ],
        ], $mockClient->getLastPendingRequest()?->body()?->all());
    }

    public function test_optional_fields_are_left_out_of_the_request_body(): void
    {
        $payload = new CreateCustomerPayload(
            firstName: 'Jane',
            lastName: 'Doe',
            email: 'jane@example.com',
            password: 'SecurePassword123!',
        );

        $this->assertSame([
            'firstName' => 'Jane',
            'lastName' => 'Doe',
            'email' => 'jane@example.com',
            'password' => 'SecurePassword123!',
        ], $payload->toArray());
    }
}
