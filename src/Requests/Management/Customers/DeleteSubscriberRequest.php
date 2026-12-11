<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Customers;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete a Subscriber.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/subscribers
 */
class DeleteSubscriberRequest extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        protected readonly int $subscriberId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/customers/subscribers/{$this->subscriberId}";
    }
}
