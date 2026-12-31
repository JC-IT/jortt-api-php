<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * What text recognition read from the receipt: the values a client can fill an expense with before
 * the user checks them. Every field is null when it was not found on the receipt.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class ReceiptValue extends BaseResource
{
    public function __construct(
        /**
         * What the receipt is for, as read from it.
         */
        public ?string $description,
        /**
         * Name of the supplier, as read from the receipt.
         */
        public ?string $supplier_name,
        /**
         * Invoice number printed on the receipt.
         */
        public ?string $invoice_number,
        /**
         * Invoice date printed on the receipt.
         */
        public ?string $invoice_date,
        /**
         * The VAT situation of the supplier derived from the receipt, such as `leverancier_uit_nl` for a Dutch
         * supplier. A hint for the `vat_type` of the expense, not one of its values.
         */
        public ?string $vat_type,
        /**
         * Total including VAT as printed on the receipt, positive, in the currency of the receipt. The currency is
         * `XXX` when the receipt seems not to be in euro but does not make clear which currency it is in. A cost booked
         * from it has `total_amount_incl_vat` negative in v4, where `121.00` here becomes `-121.00` on the expense, and
         * positive from v5.
         */
        public ?Amount $amount_incl_vat,
        /**
         * Total excluding VAT as printed on the receipt, positive, in the currency of the receipt.
         */
        public ?Amount $amount_excl_vat,
        /**
         * IBANs found on the receipt. Empty when none was found.
         *
         * @var list<string>
         */
        public array $iban_codes,
        /**
         * VAT numbers found on the receipt. Empty when none was found.
         *
         * @var list<string>
         */
        public array $vat_numbers,
        /**
         * Chamber of Commerce numbers found on the receipt. Empty when none was found.
         *
         * @var list<string>
         */
        public array $coc_numbers,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            description: $data['description'] ?? null,
            supplier_name: $data['supplier_name'] ?? null,
            invoice_number: $data['invoice_number'] ?? null,
            invoice_date: $data['invoice_date'] ?? null,
            vat_type: $data['vat_type'] ?? null,
            amount_incl_vat: isset($data['amount_incl_vat']) ? Amount::fromArray($data['amount_incl_vat']) : null,
            amount_excl_vat: isset($data['amount_excl_vat']) ? Amount::fromArray($data['amount_excl_vat']) : null,
            iban_codes: $data['iban_codes'] ?? null,
            vat_numbers: $data['vat_numbers'] ?? null,
            coc_numbers: $data['coc_numbers'] ?? null,
        );
    }
}
