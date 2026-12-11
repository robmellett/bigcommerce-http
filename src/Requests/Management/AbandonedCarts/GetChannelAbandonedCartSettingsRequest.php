<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\AbandonedCarts;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a channel's abandoned cart settings.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/abandoned-carts
 */
class GetChannelAbandonedCartSettingsRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly int $channelId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/abandoned-carts/settings/channels/{$this->channelId}";
    }
}
