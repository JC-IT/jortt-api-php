<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The bookkept balance of one bank account.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class BankAccountBalance extends BaseResource
{
    public function __construct(
        /**
         * IBAN or account number of the bank account; its nickname when it has neither (Revolut).
         */
        public string $number,
        /**
         * Name of the bank, or null when unknown.
         */
        public ?string $name,
        /**
         * Balance as bookkept, through the current month: positive for money in the account, negative when it is
         * overdrawn.
         */
        public Amount $balance,
        /**
         * Place of the bank account in the saved order of the cash and the bank accounts, counted from 0 over the bank
         * accounts, the cash and the liquid assets together.
         */
        public int $position,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            number: $data['number'] ?? null,
            name: $data['name'] ?? null,
            balance: Amount::fromArray($data['balance'] ?? null),
            position: $data['position'] ?? null,
        );
    }
}
