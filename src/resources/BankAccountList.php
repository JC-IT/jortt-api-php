<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The bank accounts of the organization.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class BankAccountList extends BaseResource
{
    public function __construct(
        /**
         * Every bank account, archived ones included, by IBAN.
         *
         * @var list<BankAccount>
         */
        public array $bank_accounts,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            bank_accounts: BankAccount::fromList($data['bank_accounts'] ?? null),
        );
    }
}
