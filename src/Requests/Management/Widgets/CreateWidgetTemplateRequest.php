<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Widgets;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create a Widget Template.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/widgets
 */
class CreateWidgetTemplateRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['name' => 'Banner', 'template' => '<h1>{{title}}</h1>']
     */
    public function __construct(
        protected readonly array $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/content/widget-templates';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
