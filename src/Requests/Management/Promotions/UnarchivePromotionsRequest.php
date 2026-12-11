<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Requests\Management\Promotions;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Unarchive multiple Promotions.
 *
 * @see https://developer.bigcommerce.com/docs/rest-management/promotions
 */
class UnarchivePromotionsRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<int, int>  $ids  e.g. [12, 13]
     */
    public function __construct(
        protected readonly array $ids,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/promotions/unarchive';
    }

    /**
     * @return array<int, int>
     */
    protected function defaultBody(): array
    {
        return $this->ids;
    }
}
