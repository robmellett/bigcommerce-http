<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Widgets;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete a Widget Template.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/widgets
 */
class DeleteWidgetTemplateRequest extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        protected readonly string $uuid,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/content/widget-templates/{$this->uuid}";
    }
}
