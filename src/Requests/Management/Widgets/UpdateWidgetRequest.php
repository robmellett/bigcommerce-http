<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Widgets;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update a Widget.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/widgets
 */
class UpdateWidgetRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['widget_configuration' => ['title' => 'Winter sale']]
     */
    public function __construct(
        protected readonly string $uuid,
        protected readonly array $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/content/widgets/{$this->uuid}";
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
