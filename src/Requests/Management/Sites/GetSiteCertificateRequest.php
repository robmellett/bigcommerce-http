<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Sites;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a Site's SSL certificate.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/sites
 */
class GetSiteCertificateRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly int $siteId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/sites/{$this->siteId}/certificate";
    }
}
