<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * A bank account of the organization.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class BankAccount extends BaseResource
{
    public function __construct(
        /**
         * Identifier of the bank account.
         */
        public string $id,
        /**
         * IBAN of the bank account.
         */
        public ?string $iban,
        /**
         * Name of the bank.
         */
        public ?string $bank,
        /**
         * Name of the account holder.
         */
        public ?string $in_the_name_of,
        /**
         * BIC of the bank.
         */
        public ?string $bic,
        /**
         * Whether the bank account is archived.
         */
        public ?bool $archived,
        /**
         * Account number of an account without an IBAN.
         */
        public ?string $bank_account_number,
        /**
         * Name the bank gave the account, when it has one.
         */
        public ?string $account_nickname,
        /**
         * Description the organization gave the bank account.
         */
        public ?string $description,
        /**
         * How the transactions arrive: `mt940` for uploaded bank files, `jortt_open_banking` or `yolt` for a bank
         * connection.
         */
        public ?string $bank_data_provider,
        /**
         * First day the transactions of the account are imported from.
         */
        public ?string $start_date,
        /**
         * The account in one readable value: the IBAN in groups of four, `NL91 ABNA 0417 1643 00`, else the account
         * number, else the nickname.
         */
        public ?string $number,
        /**
         * Name of the bank. For an account without a `bank_data_provider` it is the bank of its newest transaction, and
         * null without transactions.
         */
        public ?string $bank_name,
        /**
         * The bookkept balance of the account today: positive for money on the account, negative when it is overdrawn.
         * An overdraft of €200 is `-200.00`.
         */
        public Amount $balance,
        /**
         * Date of the newest transaction, or null without transactions.
         */
        public ?string $last_transaction_date,
        /**
         * Where to act on the bank account.
         */
        public BankAccountLinks $_links,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            id: $data['id'] ?? null,
            iban: $data['iban'] ?? null,
            bank: $data['bank'] ?? null,
            in_the_name_of: $data['in_the_name_of'] ?? null,
            bic: $data['bic'] ?? null,
            archived: $data['archived'] ?? null,
            bank_account_number: $data['bank_account_number'] ?? null,
            account_nickname: $data['account_nickname'] ?? null,
            description: $data['description'] ?? null,
            bank_data_provider: $data['bank_data_provider'] ?? null,
            start_date: $data['start_date'] ?? null,
            number: $data['number'] ?? null,
            bank_name: $data['bank_name'] ?? null,
            balance: Amount::fromArray($data['balance'] ?? null),
            last_transaction_date: $data['last_transaction_date'] ?? null,
            _links: BankAccountLinks::fromArray($data['_links'] ?? null),
        );
    }
}
