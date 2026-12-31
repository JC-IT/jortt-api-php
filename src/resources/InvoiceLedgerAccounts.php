<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The ledger accounts the lines of an invoice or estimate can be booked on.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class InvoiceLedgerAccounts extends BaseResource
{
    public function __construct(
        /**
         * The accounts, as a tree in display order.
         *
         * @var list<InvoiceLedgerAccount>
         */
        public array $ledger_accounts,
        /**
         * The account a line is booked on when it names none and its customer has no default ledger account: revenue
         * from invoices (omzet uit facturen).
         */
        public string $default_ledger_account_id,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            ledger_accounts: InvoiceLedgerAccount::fromList($data['ledger_accounts'] ?? null),
            default_ledger_account_id: $data['default_ledger_account_id'] ?? null,
        );
    }
}
