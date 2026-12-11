<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Themes;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Start a Theme download job. Poll the returned job with GetThemeJobRequest
 * for the download URL.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/themes
 */
class DownloadThemeRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['which' => 'last_activated']
     */
    public function __construct(
        protected readonly string $uuid,
        protected readonly array $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/themes/{$this->uuid}/actions/download";
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
