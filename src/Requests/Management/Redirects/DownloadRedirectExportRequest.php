<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Redirects;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Download a Redirect export file.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/redirects
 */
class DownloadRedirectExportRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly string $uuid,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/storefront/redirects/imex/export/{$this->uuid}/download";
    }
}
