<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\ManagementV2\Currencies;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete a Currency.
 *
 * Send through the Management API v2 connector
 * (BigcommerceHttp::managementV2()).
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/currencies
 */
class DeleteCurrencyRequest extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        protected readonly int $currencyId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/currencies/{$this->currencyId}";
    }
}
