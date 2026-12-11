<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Promotions;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get the latest asynchronous Promotion task.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/promotions
 */
class GetLatestPromotionTaskRequest extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/promotions/latest-task';
    }
}
