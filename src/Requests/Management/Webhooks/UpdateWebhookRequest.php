<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Webhooks;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update a Webhook.
 *
 * @see https://developer.bigcommerce.com/docs/integrations/webhooks
 */
class UpdateWebhookRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['is_active' => false]
     */
    public function __construct(
        protected readonly int $webhookId,
        protected readonly array $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/hooks/{$this->webhookId}";
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
