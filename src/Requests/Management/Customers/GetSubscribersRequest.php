<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Customers;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get all Subscribers.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/subscribers
 */
class GetSubscribersRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['email' => 'jane@example.com']
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/customers/subscribers';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
