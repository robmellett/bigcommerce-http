<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Widgets;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a single Placement.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/widgets
 */
class GetPlacementRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly string $uuid,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/content/placements/{$this->uuid}";
    }
}
