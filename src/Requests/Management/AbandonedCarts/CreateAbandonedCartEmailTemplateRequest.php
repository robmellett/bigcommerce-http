<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\AbandonedCarts;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create an abandoned cart email template.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/abandoned-cart-emails
 */
class CreateAbandonedCartEmailTemplateRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['notify_at_minutes' => 60, 'email_subject' => 'You left something behind', 'is_active' => true]
     * @param  array<string, mixed>|null  $queryParams  e.g. ['channel_id' => 1]
     */
    public function __construct(
        protected readonly array $payload,
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/marketing/abandoned-cart-emails';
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
