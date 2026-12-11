<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Pages;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create Pages.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/pages
 */
class CreatePagesRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<int, array<string, mixed>>  $data  e.g. [['name' => 'About us', 'type' => 'page', 'body' => '<p>Hello</p>', 'is_visible' => true, 'channel_id' => 1]]
     */
    public function __construct(
        protected readonly array $data,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/content/pages';
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function defaultBody(): array
    {
        return $this->data;
    }
}
