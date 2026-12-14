<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Customers;

use RobMellett\BigcommerceHttp\Data\Management\Customers\CreateCustomerPayload;
use RobMellett\BigcommerceHttp\Data\Management\Customers\Customer;
use RobMellett\BigcommerceHttp\Data\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create one or more Customers in a single batch call.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/customers#create-customers
 */
class CreateCustomersRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  list<array<string, mixed>|CreateCustomerPayload>  $data  e.g. [['email' => 'jane@example.com', 'first_name' => 'Jane', 'last_name' => 'Doe', 'company' => '', 'addresses' => []]]
     */
    public function __construct(
        protected readonly array $data,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/customers';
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
     * @return list<Customer>
     */
    public function createDtoFromResponse(Response $response): array
    {
        return array_values(array_map(Customer::fromArray(...), $response->json('data') ?? []));
    }
}
