<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Widgets;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get all Widget Templates.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/widgets
 */
class GetWidgetTemplatesRequest extends Request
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
        return '/content/widget-templates';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
