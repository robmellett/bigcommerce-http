<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Widgets;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a single Widget Template.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/widgets
 */
class GetWidgetTemplateRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly string $uuid,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/content/widget-templates/{$this->uuid}";
    }
}
