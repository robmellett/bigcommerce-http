<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Promotions;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete a coupon code by its code.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/promotions
 */
class DeletePromotionCodeByCodeRequest extends Request
{
    protected Method $method = Method::DELETE;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['code' => 'SAVE10']
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/promotions/codes';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
