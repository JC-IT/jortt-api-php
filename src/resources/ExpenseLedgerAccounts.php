<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The ledger accounts an expense of one type can be booked on.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class ExpenseLedgerAccounts extends BaseResource
{
    public function __construct(
        /**
         * The expense type the accounts are for.
         *
         * @var 'cost'|'income'|'balance'|'asset'
         */
        public string $expense_type,
        /**
         * The accounts, as a tree in display order.
         *
         * @var list<LedgerAccount>
         */
        public array $ledger_accounts,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            expense_type: $data['expense_type'] ?? null,
            ledger_accounts: LedgerAccount::fromList($data['ledger_accounts'] ?? null),
        );
    }
}
