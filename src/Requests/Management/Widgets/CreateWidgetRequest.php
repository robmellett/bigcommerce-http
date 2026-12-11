<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Widgets;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create a Widget.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/widgets
 */
class CreateWidgetRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['name' => 'Summer banner', 'widget_template_uuid' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', 'widget_configuration' => ['title' => 'Summer sale']]
     */
    public function __construct(
        protected readonly array $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/content/widgets';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
