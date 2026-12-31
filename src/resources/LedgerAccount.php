<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * A ledger account (category) a booking can be made on.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class LedgerAccount extends BaseResource
{
    public function __construct(
        /**
         * Identifier to send as `ledger_account_id`.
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
         * Whether a booking can be made on it. A group above other accounts is listed for the tree but cannot be booked
         * on.
         */
        public bool $selectable,
        /**
         * Whether an expense on it can carry VAT. False for accounts without VAT, such as interest and bank costs: an
         * expense with `vat_line_items` on one is refused with 422.
         */
        public bool $vat_allowed,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            ledger_account_id: $data['ledger_account_id'] ?? null,
            parent_ledger_account_id: $data['parent_ledger_account_id'] ?? null,
            name: $data['name'] ?? null,
            selectable: $data['selectable'] ?? null,
            vat_allowed: $data['vat_allowed'] ?? null,
        );
    }
}
