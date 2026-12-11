<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Sites;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Upload or replace a Site's SSL certificate.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/sites
 */
class UpsertSiteCertificateRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  array<string, mixed>  $payload  e.g. ['certificate' => '-----BEGIN CERTIFICATE-----...', 'private_key' => '-----BEGIN PRIVATE KEY-----...']
     */
    public function __construct(
        protected readonly int $siteId,
        protected readonly array $payload,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/sites/{$this->siteId}/certificate";
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
