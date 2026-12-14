<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Data\Management\Payments;

/**
 * A payment method that can be used to pay for an order. Its $id is the payment_method_id for ProcessPaymentPayload.
 */
readonly class AcceptedPaymentMethod
{
    /**
     * @param  list<SupportedInstrument>  $supportedInstruments
     * @param  list<StoredInstrument>  $storedInstruments
     */
    public function __construct(
        public string $id,
        public string $name,
        public string $type,
        public bool $testMode,
        public array $supportedInstruments,
        public array $storedInstruments,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) $data['id'],
            name: (string) ($data['name'] ?? ''),
            type: (string) ($data['type'] ?? ''),
            testMode: (bool) ($data['test_mode'] ?? false),
            supportedInstruments: array_map(SupportedInstrument::fromArray(...), $data['supported_instruments'] ?? []),
            storedInstruments: array_map(StoredInstrument::fromArray(...), $data['stored_instruments'] ?? []),
        );
    }
}
