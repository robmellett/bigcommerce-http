<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\AbandonedCarts;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete an abandoned cart email template.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/abandoned-cart-emails
 */
class DeleteAbandonedCartEmailTemplateRequest extends Request
{
    protected Method $method = Method::DELETE;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['channel_id' => 1]
     */
    public function __construct(
        protected readonly int $emailTemplateId,
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/marketing/abandoned-cart-emails/{$this->emailTemplateId}";
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
