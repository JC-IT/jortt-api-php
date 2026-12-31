<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * A transaction on a bank account.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class BankTransaction extends BaseResource
{
    public function __construct(
        /**
         * Identifier of the bank transaction.
         */
        public string $id,
        /**
         * Date of the transaction.
         */
        public ?string $date,
        /**
         * Description of the transaction.
         */
        public ?string $description,
        /**
         * Name of the counterparty.
         */
        public ?string $contra_account_owner,
        /**
         * IBAN of the counterparty.
         */
        public ?string $contra_account_iban,
        /**
         * Amount of the transaction: positive for money received, negative for money paid.
         */
        public ?Amount $amount,
        /**
         * The part of the amount that is not booked yet, with the sign of `amount`: `50.00` when €150 of a received
         * €200 is booked, `-50.00` when €150 of a paid €200 is. Null when the transaction is not in the
         * bookkeeping.
         */
        public ?Amount $due_amount,
        /**
         * Where to act on the bank transaction.
         */
        public BankTransactionLinks $_links,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            id: $data['id'] ?? null,
            date: $data['date'] ?? null,
            description: $data['description'] ?? null,
            contra_account_owner: $data['contra_account_owner'] ?? null,
            contra_account_iban: $data['contra_account_iban'] ?? null,
            amount: isset($data['amount']) ? Amount::fromArray($data['amount']) : null,
            due_amount: isset($data['due_amount']) ? Amount::fromArray($data['due_amount']) : null,
            _links: BankTransactionLinks::fromArray($data['_links'] ?? null),
        );
    }
}
