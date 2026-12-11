<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Checkouts;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Add fees to a Checkout.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/checkouts
 */
class AddCheckoutFeesRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['fees' => [['type' => 'custom_fee', 'name' => 'Handling', 'display_name' => 'Handling', 'cost' => 2.5, 'source' => 'app']]]
     */
    public function __construct(
        protected readonly string $checkoutId,
        protected readonly array $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/checkouts/{$this->checkoutId}/fees";
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
