<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Pages;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get a single Page.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/pages
 */
class GetPageRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly int $pageId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/content/pages/{$this->pageId}";
    }
}
