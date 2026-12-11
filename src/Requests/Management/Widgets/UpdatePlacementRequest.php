<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Widgets;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update a Placement.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/widgets
 */
class UpdatePlacementRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['status' => 'inactive']
     */
    public function __construct(
        protected readonly string $uuid,
        protected readonly array $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/content/placements/{$this->uuid}";
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
