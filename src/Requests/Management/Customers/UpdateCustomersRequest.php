<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Customers;

use RobMellett\BigcommerceHttp\Data\Management\Customers\Customer;
use RobMellett\BigcommerceHttp\Data\Management\Customers\UpdateCustomerPayload;
use RobMellett\BigcommerceHttp\Data\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update one or more Customers in a single batch call. Each item must include the customer `id`.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/customers#update-customers
 */
class UpdateCustomersRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  list<array<string, mixed>|UpdateCustomerPayload>  $data  e.g. [['id' => 11, 'first_name' => 'Janet']]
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
