<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Webhooks;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get webhook admin information. Returns blocked domains and the email
 * addresses notified when a webhook is deactivated.
 *
 * @see https://developer.bigcommerce.com/docs/integrations/webhooks
 */
class GetWebhooksAdminRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['is_active' => false]
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/hooks/admin';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
