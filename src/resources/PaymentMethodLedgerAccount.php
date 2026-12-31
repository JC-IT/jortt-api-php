<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * A ledger account a payment of an invoice or expense can be registered on.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class PaymentMethodLedgerAccount extends BaseResource
{
    public function __construct(
        /**
         * Identifier of the ledger account.
         */
        public string $ledger_account_id,
        /**
         * Name of the ledger account.
         */
        public ?string $description,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            ledger_account_id: $data['ledger_account_id'] ?? null,
            description: $data['description'] ?? null,
        );
    }
}
