<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * A line of an invoice.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class InvoiceLineItem extends BaseResource
{
    public function __construct(
        /**
         * Description of the line.
         */
        public ?string $description,
        /**
         * Number of units.
         */
        public ?string $quantity,
        /**
         * Ledger account the line is booked on.
         */
        public ?string $ledger_account_id,
        /**
         * The VAT percentage applied, or null when the line carries none.
         */
        public ?Vat $vat,
        /**
         * Price of one unit, negative on a line entered with a negative price. Excludes VAT unless the invoice uses
         * `net_amounts`.
         */
        public ?UnitPriceAmount $amount,
        /**
         * Total of the line, excluding VAT: negative for a line that takes off the total.
         */
        public ?Amount $total_amount_ex_vat,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            description: $data['description'] ?? null,
            quantity: $data['quantity'] ?? null,
            ledger_account_id: $data['ledger_account_id'] ?? null,
            vat: isset($data['vat']) ? Vat::fromArray($data['vat']) : null,
            amount: isset($data['amount']) ? UnitPriceAmount::fromArray($data['amount']) : null,
            total_amount_ex_vat: isset($data['total_amount_ex_vat']) ? Amount::fromArray($data['total_amount_ex_vat']) : null,
        );
    }
}
