<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Checkouts;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update a consignment, for example to select a shipping option.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/checkouts
 */
class UpdateManagementCheckoutConsignmentRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['shipping_option_id' => 'abc123']
     * @param  array<string, mixed>|null  $queryParams  e.g. ['include' => 'consignments.available_shipping_options']
     */
    public function __construct(
        protected readonly string $checkoutId,
        protected readonly string $consignmentId,
        protected readonly array $payload,
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/checkouts/{$this->checkoutId}/consignments/{$this->consignmentId}";
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
