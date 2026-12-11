<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Webhooks;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get all Webhooks.
 *
 * @see https://developer.bigcommerce.com/docs/integrations/webhooks
 */
class GetWebhooksRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['is_active' => true, 'scope' => 'store/order/*']
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/hooks';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
