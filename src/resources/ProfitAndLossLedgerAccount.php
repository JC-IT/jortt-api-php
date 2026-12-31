<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * A ledger account within a section of the profit and loss report.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class ProfitAndLossLedgerAccount extends BaseResource
{
    public function __construct(
        /**
         * Identifier of the ledger account.
         */
        public string $id,
        /**
         * Identifier of the ledger account this one is booked under. At depth 1 that is the section itself, which is
         * not in the list.
         */
        public string $parent_id,
        /**
         * Name of the ledger account.
         */
        public string $name,
        /**
         * Position in the ledger account hierarchy; depth 1 is the top level of the section.
         */
        public int $depth,
        /**
         * The total of this ledger account over the period, its child accounts included.
         */
        public SidedAmount $amount,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            id: $data['id'] ?? null,
            parent_id: $data['parent_id'] ?? null,
            name: $data['name'] ?? null,
            depth: $data['depth'] ?? null,
            amount: SidedAmount::fromArray($data['amount'] ?? null),
        );
    }
}
