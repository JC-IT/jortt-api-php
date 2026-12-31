<?php

declare(strict_types=1);

namespace JCIT\jortt\endpoints;

use JCIT\jortt\Page;
use JCIT\jortt\resources\Expense;
use JCIT\jortt\resources\ExpenseLedgerAccounts;
use JCIT\jortt\resources\ExpenseVatRates;
use JCIT\jortt\resources\PaymentMethodLedgerAccounts;
use JCIT\jortt\resources\PaymentMethodSource;

/**
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 *
 * @see https://developer.jortt.nl/#tag-expenses
 *
 * @phpstan-type AmountInput array{
 *     value: string,
 *     currency: 'EUR',
 * }
 * @phpstan-type AssetInput array{
 *     purchase_date: string,
 *     usage_start_date: string,
 *     is_amortized: bool,
 *     duration_of_use_in_months: int,
 *     residual_value: NonNegativeAmountInput,
 *     purchase_costs?: NonNegativeAmountInput|null,
 * }
 * @phpstan-type DeleteExpensesInput array{
 *     ids: list<string>,
 *     force?: bool,
 * }
 * @phpstan-type ExpenseInput array{
 *     expense_type: 'cost'|'income'|'balance'|'asset',
 *     description: string,
 *     ledger_account_id: string,
 *     vat_date?: string|null,
 *     delivery_period?: string|null,
 *     delivery_period_end?: string|null,
 *     vat_type?: 'btw_type_leverancier_uit_nl'|'btw_type_leverancier_uit_nl_btw_verlegd'|'btw_type_leverancier_binnen_eu'|'btw_type_leverancier_binnen_eu_btw_verlegd'|'btw_type_leverancier_buiten_eu'|'btw_type_leverancier_buiten_eu_btw_verlegd'|'btw_type_particulier_binnen_de_eu_margeregeling_hoog'|'btw_type_leverancier_reisproduct_reisbureauregeling_hoog'|'btw_type_klant_uit_nl'|'btw_type_klant_uit_nl_btw_verlegd'|'btw_type_klant_buiten_eu_goederen'|'btw_type_klant_binnen_eu_btw_verlegd'|'btw_type_klant_buiten_eu_diensten'|null,
 *     total_amount_incl_vat: AmountInput,
 *     vat_line_items?: list<VatLineItemInput>,
 *     approved?: bool,
 *     asset?: AssetInput|null,
 *     label_ids?: list<string>,
 *     customer_vat_number?: string|null,
 *     side?: 'debit'|'credit'|null,
 * }
 * @phpstan-type NonNegativeAmountInput array{
 *     value: string,
 *     currency: 'EUR',
 * }
 * @phpstan-type ReceiptInput array{
 *     receipt_id: string,
 * }
 * @phpstan-type VatInput array{
 *     value: string,
 *     category?: 'exempt'|'margin_goods_high'|'travel_services_high'|null,
 * }
 * @phpstan-type VatLineItemInput array{
 *     vat?: VatInput|null,
 *     vat_amount: AmountInput,
 * }
 */
class ExpensesEndpoint extends BaseEndpoint
{
    /**
     * Attach a receipt to an expense.
     *
     * Attaches a receipt from the inbox to the expense, replacing the receipt it had. A receipt
     * already attached to an expense, this one
     * included, is refused with 422 `operation.invalid` and the detail `receipt_already_attached`.
     *
     * A cost expense takes what was recognised on the receipt: `vat_date`, `delivery_period` and
     * `delivery_period_end` become the invoice date, and `vat_type` and `vat_line_items` become those of the
     * receipt. A delivery period of more than one month is kept, the VAT amount is only taken when the
     * total of the receipt equals `total_amount_incl_vat`, and nothing is taken in a closed year.
     *
     * Required scope: `bookkeeping:write`
     *
     * @param string $id Identifier of the expense.
     * @param array<string, mixed> $data
     * @phpstan-param ReceiptInput $data
     */
    public function attachReceipt(string $id, array $data): Expense
    {
        return $this->requestResource(
            Expense::class,
            'POST',
            $this->path('/v5/expenses/{id}/receipt', ['id' => $id]),
            body: $data,
        );
    }

    /**
     * Create an expense.
     *
     * Books an expense of any type. The fields that apply depend on `expense_type`; the table on
     * `ExpenseInputV5` lists them. Amounts are in euros, as strings with at most two decimals, and
     * `total_amount_incl_vat` includes VAT. It is positive for a cost, for income and for an asset,
     * and negative for a credit note. Every `vat_amount` carries the same sign as the total. A
     * balance booking takes an amount that is never negative, and the `side` of its ledger account
     * to book it on.
     *
     * The server derives the expense number, and for an asset the VAT date (the first day of the
     * purchase month) and the approval (an asset is always approved). An expense of another type
     * is approved only when `approved` is true.
     *
     * **A cost** of 121.00 including 21.00 VAT, bought in March:
     *
     * ```json
     * {"expense_type": "cost", "description": "Office chair", "ledger_account_id": "<from
     * /v5/expenses/ledger_accounts/cost>",
     * "vat_date": "2026-03-15", "delivery_period": "2026-03-15", "vat_type": "btw_type_leverancier_uit_nl",
     * "total_amount_incl_vat": {"value": "121.00", "currency": "EUR"},
     * "vat_line_items": [{"vat_amount": {"value": "21.00", "currency": "EUR"}}], "approved": true}
     * ```
     *
     * **A credit note** for that cost has the same fields with both amounts negative: `-121.00` and
     * `-21.00`.
     *
     * **Income** of 121.00 at 21% VAT, booked without an invoice:
     *
     * ```json
     * {"expense_type": "income", "description": "Sale at a fair", "ledger_account_id": "<from
     * /v5/expenses/ledger_accounts/income>",
     * "vat_date": "2026-03-15", "delivery_period": "2026-03-15",
     * "total_amount_incl_vat": {"value": "121.00", "currency": "EUR"},
     * "vat_line_items": [{"vat": {"value": "0.21"}, "vat_amount": {"value": "21.00", "currency": "EUR"}}]}
     * ```
     *
     * **Income** of 250.00 from a business in Germany, with the VAT reverse charged:
     *
     * ```json
     * {"expense_type": "income", "description": "Advertising payout", "ledger_account_id": "<from
     * /v5/expenses/ledger_accounts/income>",
     * "vat_date": "2026-03-15", "delivery_period": "2026-03-15", "vat_type": "btw_type_klant_binnen_eu_btw_verlegd",
     * "customer_vat_number": "DE123456789", "total_amount_incl_vat": {"value": "250.00", "currency": "EUR"}}
     * ```
     *
     * **A balance booking** of 500.00 credited to its ledger account, which carries no VAT:
     *
     * ```json
     * {"expense_type": "balance", "description": "Private deposit", "ledger_account_id": "<from
     * /v5/expenses/ledger_accounts/balance>",
     * "vat_date": "2026-03-15", "total_amount_incl_vat": {"value": "500.00", "currency": "EUR"}, "side": "credit"}
     * ```
     *
     * **An asset** bought for 1210.00 including 210.00 VAT, depreciated over 5 years to 0:
     *
     * ```json
     * {"expense_type": "asset", "description": "Laptop", "ledger_account_id": "<from
     * /v5/expenses/ledger_accounts/asset>",
     * "vat_type": "btw_type_leverancier_uit_nl", "total_amount_incl_vat": {"value": "1210.00", "currency": "EUR"},
     * "vat_line_items": [{"vat_amount": {"value": "210.00", "currency": "EUR"}}],
     * "asset": {"purchase_date": "2026-03-10", "usage_start_date": "2026-03-10", "is_amortized": true,
     * "duration_of_use_in_months": 60, "residual_value": {"value": "0.00", "currency": "EUR"}}}
     * ```
     *
     * The 422 answers to expect, by `details[].key`:
     *
     * - `is_missing`, `is_invalid`, `is_unknown`, `is_null` (`params.invalid`): a field is missing for
     * the `expense_type`, malformed, not part of the request, or null where it may not be. A field
     * sent for a type it does not apply to is `is_invalid`, with the message `does not apply to
     * expense_type cost`. `param` names the field.
     * - `ledger_account_expense_type_mismatch`: the ledger account does not suit the type.
     * Take one from the list for that type.
     * - `vat_not_allowed_on_ledger_account`: `vat_line_items` on a ledger account that takes no VAT,
     * such as interest and bank costs (`vat_allowed` false in the list). Leave them out, or pick
     * another account.
     * - `vat_percentage_only_allowed_for_income_expenses`: a `vat` percentage on a cost or asset.
     * Leave `vat` out and send only the `vat_amount`.
     * - `margin_scheme_vat_type_not_allowed`, `margin_scheme_vat_type_not_allowed_for_never_vat`:
     * a margin scheme `vat_type` the organization has not switched on.
     * - `is_invalid` on an amount or date from the domain, such as `vat_line_items` that add up to
     * more than the total, a VAT amount with the other sign, `delivery_period_end` before
     * `delivery_period`, an asset's `usage_start_date` before its `purchase_date`, a residual value
     * above the purchase costs, purchase costs below 450.00, or depreciating more than 20% a year.
     * - `changes_in_closed_year`, `changes_before_start_date`: a date
     * falls in a closed bookkeeping year, or before the start date of the bookkeeping in jortt.
     * - `vat_type_not_allowed_on_ledger_account`: an income `vat_type` with the VAT reverse charged,
     * for an export or for a service taxed outside the EU on a ledger account that takes no VAT.
     * Send `btw_type_klant_uit_nl`, or pick another account.
     * - `income_vat_type_not_allowed`: an income `vat_type` with the VAT reverse charged, for an
     * export or for a service taxed outside the EU, sent for an organization that is not Dutch or
     * files no VAT returns.
     * - `is_invalid` (`params.invalid`) on `vat_line_items` with such an income `vat_type`, which
     * takes no VAT, and on `customer_vat_number` with any `vat_type` but
     * `btw_type_klant_binnen_eu_btw_verlegd`. Leave the field out.
     * - `dutch_vat_number`, `not_an_eu_vat_number`, `invalid_format` on `customer_vat_number`: the
     * number is Dutch, does not start with the country code of another EU country, or does not have
     * the format of that country. Book a Dutch customer with `btw_type_klant_uit_nl_btw_verlegd`;
     * write a Greek number with `EL`.
     *
     * Required scope: `bookkeeping:write`
     *
     * @param array<string, mixed> $data
     * @phpstan-param ExpenseInput $data
     */
    public function create(array $data): Expense
    {
        return $this->requestResource(
            Expense::class,
            'POST',
            '/v5/expenses',
            body: $data,
        );
    }

    /**
     * Delete an expense.
     *
     * Deletes an expense of any type, and with an expense of type `asset` the asset it purchased. An
     * approved expense is part of the bookkeeping, so deleting one takes `force=true`; without it the
     * request is answered with 422 `operation.invalid` and the detail
     * `cannot_delete_approved_without_force`. An asset is always approved. An expense dated in a
     * closed bookkeeping year is refused, also with `force`, with 422 `operation.year_closed` and
     * the detail `changes_in_closed_year`.
     *
     * Required scope: `bookkeeping:write`
     *
     * @param string $id Identifier of the expense.
     * @param bool|null $force Also delete the expense when it is approved. Defaults to false.
     */
    public function delete(string $id, ?bool $force = null): void
    {
        $this->client->request(
            'DELETE',
            $this->path('/v5/expenses/{id}', ['id' => $id]),
            query: [
                'force' => $force,
            ],
        );
    }

    /**
     * Delete several expenses.
     *
     * Deletes the expenses named in `ids` together, under the rules of deleting one: with an expense of
     * type `asset` the asset it purchased goes too, and an approved expense needs `force` true. Either
     * all of them are deleted or none is.
     *
     * - 404 `resource.not_found` when an id is not an expense; `details[].param` names each one, as
     * `ids[2]`.
     * - 422 `operation.invalid` with a `cannot_delete_approved_without_force` detail for each
     * approved expense when `force` is not true, `param` naming it as `ids[0]`.
     * - 422 `operation.year_closed` with the detail `changes_in_closed_year` when one is dated
     * in a closed bookkeeping year, also with `force`. That detail does not say which one.
     * - 422 `params.invalid` for an empty list, more than 100 ids or an id listed twice.
     *
     * Required scope: `bookkeeping:write`
     *
     * @param array<string, mixed> $data
     * @phpstan-param DeleteExpensesInput $data
     */
    public function deleteMultiple(array $data): void
    {
        $this->client->request(
            'POST',
            '/v5/expenses/delete',
            body: $data,
        );
    }

    /**
     * Take the receipt off an expense.
     *
     * Takes the receipt off the expense. The receipt is not deleted: it goes back to the inbox, from where
     * it can be attached again. An expense without a receipt is answered as it is.
     *
     * Required scope: `bookkeeping:write`
     *
     * @param string $id Identifier of the expense.
     */
    public function detachReceipt(string $id): Expense
    {
        return $this->requestResource(
            Expense::class,
            'DELETE',
            $this->path('/v5/expenses/{id}/receipt', ['id' => $id]),
        );
    }

    /**
     * Get an expense.
     *
     * `total_amount_incl_vat` is positive for a cost, for income and for the purchase of an asset, and negative for a
     * credit note: a refund or a correction that lowers the cost or the income. A balance booking is never negative:
     * its `side` says whether it credits or debits its ledger account.
     *
     * Required scope: `bookkeeping:read`
     *
     * @param string $id Identifier of the expense.
     */
    public function get(string $id): Expense
    {
        return $this->requestResource(
            Expense::class,
            'GET',
            $this->path('/v5/expenses/{id}', ['id' => $id]),
        );
    }

    /**
     * List the VAT rates for an expense.
     *
     * The VAT percentages an expense delivered on `delivery_date` can carry: the rates in effect on that
     * date, narrowed by the VAT settings of the organization. An organization that never charges VAT gets no high and
     * low rates but 0% and
     * exempt; one that always charges VAT gets no exempt; the margin scheme rates only come with the
     * matching setting. One-stop-shop rates of other EU countries do not apply to expenses.
     *
     * Ask again when the delivery date of the expense changes, since the rates change over time: the
     * low rate was 6% before 2019 and 9% since.
     *
     * Required scope: `bookkeeping:read`
     *
     * @param string|null $deliveryDate The `delivery_period` of the expense, e.g. `2026-03-15`. Defaults to today.
     */
    public function getVatRates(?string $deliveryDate = null): ExpenseVatRates
    {
        return $this->requestResource(
            ExpenseVatRates::class,
            'GET',
            '/v5/expenses/vat_rates',
            query: [
                'delivery_date' => $deliveryDate,
            ],
        );
    }

    /**
     * List expenses.
     *
     * The expenses of every type, highest expense number first, 100 per page. The filters combine:
     * an expense is listed when it matches every filter sent. The date filters include the day they
     * name, and a filter left out does not narrow the list.
     *
     * `total_amount_incl_vat` is positive for a cost, for income and for the purchase of an asset, and negative for a
     * credit note: a refund or a correction that lowers the cost or the income. A balance booking is never negative:
     * its `side` says whether it credits or debits its ledger account.
     *
     * Required scope: `bookkeeping:read`
     *
     * @param 'cost'|'income'|'balance'|'asset'|null $expenseType Only the expenses of this type. Leave it out for every type.
     * @param string|null $vatDateFrom Only the expenses with a `vat_date` on or after this day.
     * @param string|null $vatDateTill Only the expenses with a `vat_date` on or before this day.
     * @param string|null $deliveryPeriodFrom Only the expenses with a `delivery_period` on or after this day. A balance booking has its `vat_date` as `delivery_period`.
     * @param string|null $deliveryPeriodTill Only the expenses with a `delivery_period` on or before this day. A balance booking has its `vat_date` as `delivery_period`.
     * @param bool|null $hasReceipt `false` for only the expenses without a receipt, the ones a receipt from the inbox can be attached to; `true` for only those with one. Leave it out for both.
     * @param string|null $query Text to search for in the description, the expense number and the total. An amount matches with or without its sign, and with a decimal comma or point: `121,00` finds a cost of 121.00, whichever sign its total is listed with.
     * @param int|null $page Page to return. Defaults to the first.
     * @return Page<Expense>
     */
    public function list(
        ?string $expenseType = null,
        ?string $vatDateFrom = null,
        ?string $vatDateTill = null,
        ?string $deliveryPeriodFrom = null,
        ?string $deliveryPeriodTill = null,
        ?bool $hasReceipt = null,
        ?string $query = null,
        ?int $page = null,
    ): Page {
        return $this->requestPage(
            Expense::class,
            '/v5/expenses',
            query: [
                'expense_type' => $expenseType,
                'vat_date_from' => $vatDateFrom,
                'vat_date_till' => $vatDateTill,
                'delivery_period_from' => $deliveryPeriodFrom,
                'delivery_period_till' => $deliveryPeriodTill,
                'has_receipt' => $hasReceipt,
                'query' => $query,
                'page' => $page,
            ],
        );
    }

    /**
     * List the ledger accounts for an expense type.
     *
     * The ledger accounts an expense of the given type can be booked on, the ones to choose the
     * `ledger_account_id` of `POST /v5/expenses` from. Only the accounts marked `selectable` take a
     * booking.
     *
     * Required scope: `bookkeeping:read`
     *
     * @param 'cost'|'income'|'balance'|'asset' $expenseType The expense type.
     */
    public function listLedgerAccounts(string $expenseType): ExpenseLedgerAccounts
    {
        return $this->requestResource(
            ExpenseLedgerAccounts::class,
            'GET',
            $this->path('/v5/expenses/ledger_accounts/{expense_type}', ['expense_type' => $expenseType]),
        );
    }

    /**
     * List the ledger accounts an expense can be paid from.
     *
     * The ledger accounts a payment of the expense can be registered on: the organization's active
     * payment methods, without payment differences and uncollectable invoices unless the expense is
     * income, and for a balance booking without the account it is booked on. Register the payment
     * with one of them through `POST /v5/payments`. Empty while the expense is not booked.
     *
     * Required scope: `bookkeeping:read`
     *
     * @param string $id Identifier of the expense.
     */
    public function listPaymentMethodLedgerAccounts(string $id): PaymentMethodLedgerAccounts
    {
        return $this->requestResource(
            PaymentMethodLedgerAccounts::class,
            'GET',
            $this->path('/v5/expenses/{id}/payment_methods/ledger_accounts', ['id' => $id]),
        );
    }

    /**
     * List the entities that can settle an expense.
     *
     * The entities whose open amount can settle the expense, such as a bank transaction: those that
     * pay the other way, booked within the last 24 months and outside a closed year, ordered by how
     * closely the amount matches. The number of suggestions is capped per kind of entity, so the
     * list holds the closest matches rather than everything outstanding. Settling an expense against
     * them is bookkeeping, so the lookup needs `bookkeeping:write`.
     *
     * Required scope: `bookkeeping:write`
     *
     * @param string $id Identifier of the expense.
     * @param int|null $page Page to return, starting at 1. Pages hold 30 entities.
     * @return Page<PaymentMethodSource>
     */
    public function listPaymentMethodSources(string $id, ?int $page = null): Page
    {
        return $this->requestPage(
            PaymentMethodSource::class,
            $this->path('/v5/expenses/{id}/payment_methods/sources', ['id' => $id]),
            query: [
                'page' => $page,
            ],
        );
    }

    /**
     * Update an expense.
     *
     * Replaces the expense with the state sent: what the request carries is the new truth, under
     * the same rules and with the same 422 answers as creating one. Send every field, not only the
     * changed ones, because what is left out is cleared or reset:
     *
     * - leaving out `approved` un-approves the expense (an asset stays approved);
     * - leaving out `label_ids` removes the labels;
     * - leaving out `vat_line_items` leaves the expense without VAT;
     * - a part of a cost booked as private use is removed, so `has_private_expense_items` becomes false.
     *
     * Income booked with the VAT reverse charged, as an export or as a service taxed outside the EU
     * keeps that `vat_type` only when it is sent again. Leaving it out answers 422 `operation.invalid`
     * with the detail `income_vat_type_left_out`;
     * send `btw_type_klant_uit_nl` to book it as income from a customer from the Netherlands instead.
     *
     * The receipt is the one exception: an update never touches it. Attach one with
     * `POST /v5/expenses/{id}/receipt`.
     *
     * A cost, income or balance booking can change into one of those other types. An expense cannot
     * change between `asset` and another type: that answers 422 `operation.invalid` with the detail
     * `expense_type_change_not_supported`; delete it and create a new one. An asset of the start
     * balance (`from_start_balance`) is changed with `PUT /v5/start_balances/assets/{id}`, and one
     * booked before assets were kept separately (`no_asset`) cannot be changed here yet.
     *
     * Required scope: `bookkeeping:write`
     *
     * @param string $id Identifier of the expense.
     * @param array<string, mixed> $data
     * @phpstan-param ExpenseInput $data
     */
    public function update(string $id, array $data): Expense
    {
        return $this->requestResource(
            Expense::class,
            'PUT',
            $this->path('/v5/expenses/{id}', ['id' => $id]),
            body: $data,
        );
    }
}
