<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Customers;

use RobMellett\BigcommerceHttp\Data\Management\Customers\CustomerAddress;
use RobMellett\BigcommerceHttp\Data\Management\Customers\CustomerAddressPayload;
use RobMellett\BigcommerceHttp\Data\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create one or more Customer Addresses in a single batch call.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/customers-addresses#create-addresses
 */
class CreateCustomersAddressesRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  list<array<string, mixed>|CustomerAddressPayload>  $data  e.g. [['customer_id' => 11, 'first_name' => 'Jane', 'last_name' => 'Doe', 'address1' => '123 Main St', 'city' => 'Austin', 'country_code' => 'US', 'postal_code' => '78751']]
     */
    public function __construct(
        protected readonly array $data,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/customers/addresses';
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function defaultBody(): array
    {
        return array_map(
            fn (array|Payload $item): array => $item instanceof Payload ? $item->toArray() : $item,
            $this->data,
        );
    }

    /**
     * @return list<CustomerAddress>
     */
    public function createDtoFromResponse(Response $response): array
    {
        return array_values(array_map(CustomerAddress::fromArray(...), $response->json('data') ?? []));
    }
}
