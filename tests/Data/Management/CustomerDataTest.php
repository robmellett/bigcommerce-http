<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Tests\Data\Management;

use RobMellett\BigcommerceHttp\Connectors\ManagementApiConnector;
use RobMellett\BigcommerceHttp\Data\Management\Customers\CreateCustomerPayload;
use RobMellett\BigcommerceHttp\Data\Management\Customers\Customer;
use RobMellett\BigcommerceHttp\Data\Management\Customers\CustomerAddress;
use RobMellett\BigcommerceHttp\Data\Management\Customers\CustomerAddressPayload;
use RobMellett\BigcommerceHttp\Data\Management\Customers\CustomerAttributePayload;
use RobMellett\BigcommerceHttp\Data\Management\Customers\CustomerAuthenticationPayload;
use RobMellett\BigcommerceHttp\Data\Management\Customers\UpdateCustomerAddressPayload;
use RobMellett\BigcommerceHttp\Data\Management\Customers\UpdateCustomerPayload;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\CreateCustomersAddressesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\CreateCustomersRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\GetCustomersRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\UpdateCustomersAddressesRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Customers\UpdateCustomersRequest;
use RobMellett\BigcommerceHttp\Tests\TestCase;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

class CustomerDataTest extends TestCase
{
    public function test_a_customers_response_becomes_a_list_of_customers(): void
    {
        $connector = $this->connectorReturning(new MockClient(['*' => MockResponse::make($this->fixture('Management/customers.json'))]));

        $customers = $connector->send(new GetCustomersRequest(['include' => 'addresses,attributes,storecredit']))->dto();

        $this->assertIsArray($customers);
        $this->assertCount(1, $customers);

        $customer = $customers[0];
        $this->assertInstanceOf(Customer::class, $customer);
        $this->assertSame(11, $customer->id);
        $this->assertSame('jane@example.com', $customer->email);
        $this->assertSame('Jane Doe', $customer->fullName());
        $this->assertSame(2, $customer->customerGroupId);
        $this->assertTrue($customer->acceptsProductReviewAbandonedCartEmails);
        $this->assertFalse($customer->forcePasswordReset);
        $this->assertSame([1, 2], $customer->channelIds);
        $this->assertSame([25.5], $customer->storeCreditAmounts);
        $this->assertSame('Gold', $customer->attributes[0]->attributeValue);
        $this->assertSame('2026-11-01T09:30:00+00:00', $customer->dateCreated?->format(DATE_ATOM));

        $address = $customer->addresses[0];
        $this->assertInstanceOf(CustomerAddress::class, $address);
        $this->assertSame(5, $address->id);
        $this->assertSame(11, $address->customerId);
        $this->assertSame('AU', $address->countryCode);
        $this->assertSame('commercial', $address->addressType);
    }

    public function test_a_customer_without_includes_still_hydrates(): void
    {
        $customer = Customer::fromArray(['id' => 12, 'email' => 'john@example.com', 'first_name' => 'John', 'last_name' => 'Doe']);

        $this->assertSame([], $customer->addresses);
        $this->assertSame([], $customer->storeCreditAmounts);
        $this->assertSame(0, $customer->customerGroupId);
        $this->assertNull($customer->dateCreated);
    }

    public function test_it_sends_create_customer_payloads_as_a_list_body(): void
    {
        $mockClient = new MockClient(['*' => MockResponse::make($this->fixture('Management/customers.json'))]);

        $customers = $this->connectorReturning($mockClient)->send(new CreateCustomersRequest([
            new CreateCustomerPayload(
                email: 'jane@example.com',
                firstName: 'Jane',
                lastName: 'Doe',
                company: 'Example Co',
                customerGroupId: 2,
                addresses: [
                    new CustomerAddressPayload(
                        firstName: 'Jane',
                        lastName: 'Doe',
                        address1: '1 Example St',
                        city: 'Melbourne',
                        countryCode: 'AU',
                        stateOrProvince: 'Victoria',
                        postalCode: '3000',
                        addressType: 'commercial',
                    ),
                ],
                attributes: [new CustomerAttributePayload(attributeId: 1, attributeValue: 'Gold')],
                authentication: new CustomerAuthenticationPayload(newPassword: 'SecurePassword123!'),
                acceptsProductReviewAbandonedCartEmails: true,
                storeCreditAmounts: [25.5],
                originChannelId: 1,
                channelIds: [1],
            ),
            ['email' => 'john@example.com', 'first_name' => 'John', 'last_name' => 'Doe'],
        ]))->dto();

        $this->assertSame([
            [
                'email' => 'jane@example.com',
                'first_name' => 'Jane',
                'last_name' => 'Doe',
                'company' => 'Example Co',
                'customer_group_id' => 2,
                'addresses' => [[
                    'first_name' => 'Jane',
                    'last_name' => 'Doe',
                    'address1' => '1 Example St',
                    'city' => 'Melbourne',
                    'state_or_province' => 'Victoria',
                    'postal_code' => '3000',
                    'country_code' => 'AU',
                    'address_type' => 'commercial',
                ]],
                'attributes' => [['attribute_id' => 1, 'attribute_value' => 'Gold']],
                'authentication' => ['new_password' => 'SecurePassword123!'],
                'accepts_product_review_abandoned_cart_emails' => true,
                'store_credit_amounts' => [['amount' => 25.5]],
                'origin_channel_id' => 1,
                'channel_ids' => [1],
            ],
            ['email' => 'john@example.com', 'first_name' => 'John', 'last_name' => 'Doe'],
        ], $mockClient->getLastPendingRequest()?->body()?->all());
        $this->assertInstanceOf(Customer::class, $customers[0]);
    }

    public function test_update_customer_payloads_send_only_the_given_fields(): void
    {
        $mockClient = new MockClient(['*' => MockResponse::make($this->fixture('Management/customers.json'))]);

        $this->connectorReturning($mockClient)->send(new UpdateCustomersRequest([
            new UpdateCustomerPayload(id: 11, firstName: 'Janet', storeCreditAmounts: []),
        ]));

        $this->assertSame(
            [['id' => 11, 'first_name' => 'Janet', 'store_credit_amounts' => []]],
            $mockClient->getLastPendingRequest()?->body()?->all(),
        );
    }

    public function test_it_sends_customer_address_payloads(): void
    {
        $mockClient = new MockClient(['*' => MockResponse::make(['data' => [$this->fixture('Management/customers.json')['data'][0]['addresses'][0]]])]);
        $connector = $this->connectorReturning($mockClient);

        $addresses = $connector->send(new CreateCustomersAddressesRequest([
            new CustomerAddressPayload(
                firstName: 'Jane',
                lastName: 'Doe',
                address1: '1 Example St',
                city: 'Melbourne',
                countryCode: 'AU',
                postalCode: '3000',
                customerId: 11,
            ),
        ]))->dto();

        $this->assertSame([[
            'customer_id' => 11,
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'address1' => '1 Example St',
            'city' => 'Melbourne',
            'postal_code' => '3000',
            'country_code' => 'AU',
        ]], $mockClient->getLastPendingRequest()?->body()?->all());
        $this->assertSame('Melbourne', $addresses[0]->city);

        $connector->send(new UpdateCustomersAddressesRequest([new UpdateCustomerAddressPayload(id: 5, city: 'Geelong')]));

        $this->assertSame([['id' => 5, 'city' => 'Geelong']], $mockClient->getLastPendingRequest()?->body()?->all());
    }

    private function connectorReturning(MockClient $mockClient): ManagementApiConnector
    {
        $connector = new ManagementApiConnector(storeHash: 'abc123', accessToken: 'token');
        $connector->withMockClient($mockClient);

        return $connector;
    }
}
