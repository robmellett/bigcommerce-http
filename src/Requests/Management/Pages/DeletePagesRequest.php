<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Pages;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete Pages.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/pages
 */
class DeletePagesRequest extends Request
{
    protected Method $method = Method::DELETE;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['id:in' => '25,26']
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/content/pages';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
