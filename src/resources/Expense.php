<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * An expense: a cost, income, balance booking or the purchase of an asset.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class Expense extends BaseResource
{
    public function __construct(
        /**
         * Identifier of the expense.
         */
        public string $id,
        /**
         * Sequential number assigned by jortt.
         */
        public ?string $expense_number,
        /**
         * Type of the expense. `asset` for the purchase of an asset (bedrijfsmiddel).
         *
         * @var 'cost'|'income'|'balance'|'asset'|null
         */
        public ?string $expense_type,
        /**
         * Description of the expense.
         */
        public string $description,
        /**
         * Identifier of the ledger account booked on.
         */
        public ?string $ledger_account_id,
        /**
         * Date the expense counts for in the VAT return.
         */
        public ?string $vat_date,
        /**
         * Start of the delivery period. Null for a balance booking and an asset, which have none.
         */
        public ?string $delivery_period,
        /**
         * End of the delivery period, or null when it has none.
         */
        public ?string $delivery_period_end,
        /**
         * For a cost or asset, where the supplier is and whether the VAT is reverse charged. For income,
         * `btw_type_klant_uit_nl_btw_verlegd` for a Dutch customer with the VAT reverse charged,
         * `btw_type_klant_buiten_eu_goederen` for goods exported outside the EU, `btw_type_klant_binnen_eu_btw_verlegd`
         * for a business in another EU country with the VAT reverse charged, `btw_type_klant_buiten_eu_diensten` for a
         * service taxed outside the EU, which stays out of the VAT return, and null for a customer from the
         * Netherlands. Null for a balance booking.
         *
         * @var 'btw_type_leverancier_uit_nl'|'btw_type_leverancier_uit_nl_btw_verlegd'|'btw_type_leverancier_binnen_eu'|'btw_type_leverancier_binnen_eu_btw_verlegd'|'btw_type_leverancier_buiten_eu'|'btw_type_leverancier_buiten_eu_btw_verlegd'|'btw_type_particulier_binnen_de_eu_margeregeling_hoog'|'btw_type_leverancier_reisproduct_reisbureauregeling_hoog'|'btw_type_klant_uit_nl_btw_verlegd'|'btw_type_klant_buiten_eu_goederen'|'btw_type_klant_binnen_eu_btw_verlegd'|'btw_type_klant_buiten_eu_diensten'|null
         */
        public ?string $vat_type,
        /**
         * Whether the expense is approved, the value `PUT` takes as `approved`.
         */
        public bool $approved,
        /**
         * When the expense was approved, or null while it is not.
         */
        public ?string $approved_at,
        /**
         * Identifier of the attached receipt, or null when the expense has none.
         */
        public ?string $receipt_id,
        /**
         * Total including VAT. Positive for a cost, for income and for the purchase of an asset: a cost of 121.00 is
         * `121.00`. Negative for a credit note: a credited cost of 121.00 is `-121.00`. Never negative for a balance
         * booking, which is booked on its `side`.
         */
        public Amount $total_amount_incl_vat,
        /**
         * VAT included in the total, with the same sign as the total: positive, and negative for a credit note.
         */
        public Amount $total_vat_amount,
        /**
         * VAT that counts for the VAT return: the total VAT less the VAT on the private part, with the same sign as the
         * total.
         */
        public Amount $grand_total_vat_amount,
        /**
         * The VAT per percentage. Empty for a balance booking or an expense without VAT.
         *
         * @var list<VatLineItem>
         */
        public array $vat_line_items,
        /**
         * The asset the expense purchased. Null for an expense of any other type, and for an asset booked before assets
         * were kept separately.
         */
        public ?Asset $asset,
        /**
         * Identifiers of the labels on the expense.
         *
         * @var list<string>
         */
        public array $label_ids,
        /**
         * Whether part of the expense is booked as private use. This API does not expose that part, and `PUT` removes
         * it, so an expense that has one is better not replaced.
         */
        public bool $has_private_expense_items,
        /**
         * Where to act on the expense.
         */
        public ExpenseLinks $_links,
        /**
         * VAT number of the customer, starting with its country code, for income with `vat_type`
         * `btw_type_klant_binnen_eu_btw_verlegd`. Null otherwise.
         */
        public ?string $customer_vat_number,
        /**
         * The part of the total that is not paid or booked yet, with the sign of the total. A cost or income of 121.00
         * of which 21.00 is paid is `100.00`. Negative for a credit note: a credited cost of 121.00 without a payment
         * is `-121.00`. `0.00` when all of it is paid.
         */
        public Amount $due_amount,
        /**
         * For a balance booking, the side of its ledger account the total is booked on: `credit` or `debit`. Null for
         * every other type.
         *
         * @var 'debit'|'credit'|null
         */
        public ?string $side,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            id: $data['id'] ?? null,
            expense_number: $data['expense_number'] ?? null,
            expense_type: $data['expense_type'] ?? null,
            description: $data['description'] ?? null,
            ledger_account_id: $data['ledger_account_id'] ?? null,
            vat_date: $data['vat_date'] ?? null,
            delivery_period: $data['delivery_period'] ?? null,
            delivery_period_end: $data['delivery_period_end'] ?? null,
            vat_type: $data['vat_type'] ?? null,
            approved: $data['approved'] ?? null,
            approved_at: $data['approved_at'] ?? null,
            receipt_id: $data['receipt_id'] ?? null,
            total_amount_incl_vat: Amount::fromArray($data['total_amount_incl_vat'] ?? null),
            total_vat_amount: Amount::fromArray($data['total_vat_amount'] ?? null),
            grand_total_vat_amount: Amount::fromArray($data['grand_total_vat_amount'] ?? null),
            vat_line_items: VatLineItem::fromList($data['vat_line_items'] ?? null),
            asset: isset($data['asset']) ? Asset::fromArray($data['asset']) : null,
            label_ids: $data['label_ids'] ?? null,
            has_private_expense_items: $data['has_private_expense_items'] ?? null,
            _links: ExpenseLinks::fromArray($data['_links'] ?? null),
            customer_vat_number: $data['customer_vat_number'] ?? null,
            due_amount: Amount::fromArray($data['due_amount'] ?? null),
            side: $data['side'] ?? null,
        );
    }
}
