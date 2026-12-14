<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Payments;

/**
 * The result of ProcessPaymentRequest.
 */
readonly class Payment
{
    /**
     * @param  string|null  $transactionType  authorization or purchase
     * @param  string  $status  success or pending
     */
    public function __construct(
        public string $id,
        public ?string $transactionType,
        public string $status,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) $data['id'],
            transactionType: $data['transaction_type'] ?? null,
            status: (string) ($data['status'] ?? ''),
        );
    }

    public function isSuccessful(): bool
    {
        return $this->status === 'success';
    }
}
