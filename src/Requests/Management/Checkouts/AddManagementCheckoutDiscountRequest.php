<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Checkouts;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Apply a manual discount to a Checkout's line items.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/checkouts
 */
class AddManagementCheckoutDiscountRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['cart' => ['discounts' => [['discounted_amount' => 5, 'name' => 'Loyalty']]]]
     */
    public function __construct(
        protected readonly string $checkoutId,
        protected readonly array $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/checkouts/{$this->checkoutId}/discounts";
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
