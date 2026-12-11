<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Pages;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete a Page.
 *
 * @see https://developer.bigcommerce.com/docs/rest-content/pages
 */
class DeletePageRequest extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        protected readonly int $pageId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return "/content/pages/{$this->pageId}";
    }
}
