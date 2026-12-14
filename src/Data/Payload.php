<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data;

use Illuminate\Contracts\Support\Arrayable;

/**
 * A typed request body. Requests that accept a Payload send its toArray() output as the JSON body.
 *
 * @implements Arrayable<string, mixed>
 */
abstract readonly class Payload implements Arrayable
{
    /**
     * @return array<string, mixed>
     */
    abstract public function toArray(): array;

    /**
     * Drop null values and empty lists so optional fields are left out of the request body.
     *
     * @param  array<string, mixed>  $values
     * @return array<string, mixed>
     */
    protected function withoutEmptyValues(array $values): array
    {
        return array_filter($values, fn (mixed $value): bool => $value !== null && $value !== []);
    }
}
