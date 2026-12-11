<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Promotions;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create a Promotion.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/promotions
 */
class CreatePromotionRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['name' => '10% off orders over $100', 'redemption_type' => 'AUTOMATIC', 'rules' => [['action' => ['cart_value' => ['discount' => ['percentage_amount' => 10]]], 'condition' => ['cart' => ['minimum_spend' => 100]]]]]
     */
    public function __construct(
        protected readonly array $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/promotions';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
