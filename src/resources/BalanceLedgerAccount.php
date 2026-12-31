<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * A ledger account within an item of the balance report.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class BalanceLedgerAccount extends BaseResource
{
    public function __construct(
        /**
         * Identifier of the ledger account. Null for the potential reserves, the amount added to make a ledger that
         * does not balance balance again, which is not a ledger account.
         */
        public ?string $id,
        /**
         * Name of the ledger account.
         */
        public string $name,
        /**
         * The position of this ledger account.
         */
        public SidedAmount $amount,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            id: $data['id'] ?? null,
            name: $data['name'] ?? null,
            amount: SidedAmount::fromArray($data['amount'] ?? null),
        );
    }
}
