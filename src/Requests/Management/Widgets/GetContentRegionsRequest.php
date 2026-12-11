<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Widgets;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get the content regions of a theme template file.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/widgets
 */
class GetContentRegionsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  array<string, mixed>|null  $queryParams  e.g. ['templateFile' => 'pages/home']
     */
    public function __construct(
        protected readonly ?array $queryParams = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/content/regions';
    }

    protected function defaultQuery(): array
    {
        return $this->queryParams ?? [];
    }
}
