<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Customers;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete Segments.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/customer-segmentation
 */
class DeleteSegmentsRequest extends Request
{
    protected Method $method = Method::DELETE;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['id:in' => '1f4a2b7c-5d6e-4f80-9a1b-2c3d4e5f6a7b']
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/segments';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
