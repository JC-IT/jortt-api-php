<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * A payment registered on an entity, such as an invoice, an expense or a bank transaction.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class Payment extends BaseResource
{
    public function __construct(
        /**
         * Identifier of the payment. Both entities it links list it under this identifier.
         */
        public string $id,
        /**
         * Amount of the payment, with the sign of the amount of the entity it pays: `121.00` on a cost, income, balance
         * booking or sales invoice of `121.00`, and `-121.00` on a credit invoice or a credited cost of `-121.00`, or
         * on a bank transaction that paid 121.00.
         */
        public Amount $amount,
        /**
         * Date the payment is booked on where it was paid from. The entity being paid is never booked before its own
         * book date: an earlier date is bridged through a prepayment account, as `book_date` of the register request
         * describes.
         */
        public ?string $book_date,
        /**
         * Ledger account the payment was made from, or null when it came from an entity.
         */
        public ?string $ledger_account_id,
        /**
         * Entity the payment was made from, or null when it came from a ledger account.
         */
        public ?string $source_id,
        /**
         * Description the payment was registered with.
         */
        public ?string $description,
        /**
         * Kind of record the payment was made from, as `type` of the `payment_methods/sources`, or `vat_declaration`
         * for a VAT period. A payment from a ledger account is a `ledger_account_booking`, or an `uncollectable` for a
         * write-off, and has no `source_id`. Null when the record no longer exists.
         *
         * @var 'invoice'|'peppol_invoice'|'expense'|'bank_transaction'|'ledger_account_booking'|'uncollectable'|'mollie_payment'|'mollie_refund'|'mollie_chargeback'|'mollie_application_fee'|'mollie_capital_repayment'|'mollie_partner_commission'|'mollie_topup'|'vat_declaration'|null
         */
        public ?string $source_type,
        /**
         * Name of the record the payment was made from, to show the payment to a person: `Factuur 2026-001` for the
         * invoice with that number, or the account number and the counterparty of a bank transaction. Null when the
         * record has no name or no longer exists.
         */
        public ?string $source_name,
        /**
         * Invoice number when `source_type` is `invoice`, or the sequential number Jortt gave the expense when it is
         * `expense`: `2026-001` or `1`. Null for every other kind of record, and for an invoice or expense that has no
         * number.
         */
        public ?string $source_number,
        /**
         * Description of the record the payment was made from: the description of an invoice, an expense or a bank
         * transaction. Not the `description` the payment was registered with. Null when the record has no description
         * or no longer exists.
         */
        public ?string $source_description,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            id: $data['id'] ?? null,
            amount: Amount::fromArray($data['amount'] ?? null),
            book_date: $data['book_date'] ?? null,
            ledger_account_id: $data['ledger_account_id'] ?? null,
            source_id: $data['source_id'] ?? null,
            description: $data['description'] ?? null,
            source_type: $data['source_type'] ?? null,
            source_name: $data['source_name'] ?? null,
            source_number: $data['source_number'] ?? null,
            source_description: $data['source_description'] ?? null,
        );
    }
}
