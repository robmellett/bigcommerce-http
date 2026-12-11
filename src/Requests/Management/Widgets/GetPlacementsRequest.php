<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Widgets;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get all Placements.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/widgets
 */
class GetPlacementsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['limit' => 50]
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/content/placements';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
