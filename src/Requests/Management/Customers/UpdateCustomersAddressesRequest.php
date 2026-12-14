<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Customers;

use RobMellett\BigcommerceHttp\Data\Management\Customers\CustomerAddress;
use RobMellett\BigcommerceHttp\Data\Management\Customers\UpdateCustomerAddressPayload;
use RobMellett\BigcommerceHttp\Data\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update one or more Customer Addresses in a single batch call. Each item must include the address `id`.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/customers-addresses#update-addresses
 */
class UpdateCustomersAddressesRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  list<array<string, mixed>|UpdateCustomerAddressPayload>  $data  e.g. [['id' => 5, 'city' => 'Round Rock']]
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
