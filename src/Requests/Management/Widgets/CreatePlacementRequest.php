<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Widgets;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create a Placement.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/widgets
 */
class CreatePlacementRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['widget_uuid' => '5f0e0b7a-6c1d-4e2f-8a9b-1c2d3e4f5a6b', 'template_file' => 'pages/home', 'region' => 'home_below_menu', 'status' => 'active']
     */
    public function __construct(
        protected readonly array $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/content/placements';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
