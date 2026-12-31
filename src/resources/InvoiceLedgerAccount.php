<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * A ledger account (category) a line of an invoice or estimate can be booked on.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class InvoiceLedgerAccount extends BaseResource
{
    public function __construct(
        /**
         * Identifier to send as the `ledger_account_id` of a line.
         */
        public string $ledger_account_id,
        /**
         * The account this one falls under, or null for a top account.
         */
        public ?string $parent_ledger_account_id,
        /**
         * Display name of the account.
         */
        public ?string $name,
        /**
         * Whether a line can be booked on it. A group above other accounts is listed for the tree but cannot be booked
         * on.
         */
        public bool $selectable,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            ledger_account_id: $data['ledger_account_id'] ?? null,
            parent_ledger_account_id: $data['parent_ledger_account_id'] ?? null,
            name: $data['name'] ?? null,
            selectable: $data['selectable'] ?? null,
        );
    }
}
