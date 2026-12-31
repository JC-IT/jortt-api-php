<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The ledger accounts a payment of an invoice or expense can be registered on.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class PaymentMethodLedgerAccounts extends BaseResource
{
    public function __construct(
        /**
         * The ledger accounts.
         *
         * @var list<PaymentMethodLedgerAccount>
         */
        public array $ledger_accounts,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            ledger_accounts: PaymentMethodLedgerAccount::fromList($data['ledger_accounts'] ?? null),
        );
    }
}
