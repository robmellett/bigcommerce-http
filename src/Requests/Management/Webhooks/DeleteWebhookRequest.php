<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Webhooks;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete a Webhook.
 *
 * @see https://developer.bigcommerce.com/docs/integrations/webhooks
 */
class DeleteWebhookRequest extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        protected readonly int $webhookId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/hooks/{$this->webhookId}";
    }
}
