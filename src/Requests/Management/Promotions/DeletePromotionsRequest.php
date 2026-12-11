<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Promotions;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete multiple Promotions.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/promotions
 */
class DeletePromotionsRequest extends Request
{
    protected Method $method = Method::DELETE;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['id:in' => '12,13']
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/promotions';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
