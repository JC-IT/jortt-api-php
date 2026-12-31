<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * A ledger account of the balance sheet and the amount it starts with. An account nothing was
 * entered on starts with `0.00` on its `usual_side`.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class LedgerAccountStartBalance extends BaseResource
{
    public function __construct(
        /**
         * Identifier of the ledger account.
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
         * Code of the account in the Dutch Referentie Grootboekschema (RGS), such as `BVrdHan` for stock, or null when
         * it has none.
         */
        public ?string $rgs_code,
        /**
         * The side of the balance sheet the account is normally on: `debit` for an asset, `credit` for equity and for a
         * debt.
         *
         * @var 'debit'|'credit'
         */
        public string $usual_side,
        /**
         * The amount the account starts with. Its `side` differs from `usual_side` for an account that starts the other
         * way around, such as VAT to reclaim instead of VAT owed.
         */
        public SidedAmount $start_balance,
        /**
         * Where to act on the start balance of the account.
         */
        public LedgerAccountLinks $_links,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            ledger_account_id: $data['ledger_account_id'] ?? null,
            parent_ledger_account_id: $data['parent_ledger_account_id'] ?? null,
            name: $data['name'] ?? null,
            rgs_code: $data['rgs_code'] ?? null,
            usual_side: $data['usual_side'] ?? null,
            start_balance: SidedAmount::fromArray($data['start_balance'] ?? null),
            _links: LedgerAccountLinks::fromArray($data['_links'] ?? null),
        );
    }
}
