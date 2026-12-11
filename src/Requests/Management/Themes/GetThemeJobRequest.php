<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Themes;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a Theme job's status and result.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/themes
 */
class GetThemeJobRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly string $jobId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/themes/jobs/{$this->jobId}";
    }
}
