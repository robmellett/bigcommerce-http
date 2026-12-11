<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Checkouts;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a channel's checkout settings.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/checkouts
 */
class GetChannelCheckoutSettingsRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly int $channelId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/checkouts/settings/channels/{$this->channelId}";
    }
}
