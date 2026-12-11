<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Shipping;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a channel's shipping settings.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/shipping-v3
 */
class GetChannelShippingSettingsRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly int $channelId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/shipping/settings/channels/{$this->channelId}";
    }
}
