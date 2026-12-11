<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Carts;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a channel's cart settings.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/carts
 */
class GetChannelCartSettingsRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly int $channelId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/carts/settings/channels/{$this->channelId}";
    }
}
