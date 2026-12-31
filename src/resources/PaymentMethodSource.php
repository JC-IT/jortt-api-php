<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * An entity whose open amount can settle an invoice, an expense or a bank transaction.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class PaymentMethodSource extends BaseResource
{
    public function __construct(
        /**
         * Identifier of the entity.
         */
        public string $source_id,
        /**
         * Kind of entity. `peppol_invoice` is a purchase invoice received through Peppol, and the `mollie_...` kinds
         * are entries of a Mollie settlement.
         *
         * @var 'invoice'|'peppol_invoice'|'expense'|'bank_transaction'|'ledger_account_booking'|'uncollectable'|'mollie_payment'|'mollie_refund'|'mollie_chargeback'|'mollie_application_fee'|'mollie_capital_repayment'|'mollie_partner_commission'|'mollie_topup'
         */
        public string $type,
        /**
         * Description of the entity.
         */
        public ?string $description,
        /**
         * Book date of the entity.
         */
        public ?string $date,
        /**
         * Amount still open on the entity, with the sign of its own amount, whatever the entities are listed for. An
         * open sales invoice, cost or income of 121.00 is `121.00`, and an open credit invoice or credited cost
         * `-121.00`. A bank transaction that received 121.00 is `121.00`, one that paid 121.00 `-121.00`. A balance
         * booking is positive on either side, as its total is.
         */
        public Amount $due_amount,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            source_id: $data['source_id'] ?? null,
            type: $data['type'] ?? null,
            description: $data['description'] ?? null,
            date: $data['date'] ?? null,
            due_amount: Amount::fromArray($data['due_amount'] ?? null),
        );
    }
}
