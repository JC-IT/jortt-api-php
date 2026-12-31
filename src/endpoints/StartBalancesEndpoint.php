<?php

declare(strict_types=1);

namespace JCIT\jortt\endpoints;

use JCIT\jortt\resources\LedgerAccountStartBalance;
use JCIT\jortt\resources\StartBalanceAsset;
use JCIT\jortt\resources\StartBalances;

/**
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 *
 * @see https://developer.jortt.nl/#tag-start-balances
 *
 * @phpstan-type LedgerAccountStartBalanceInput array{
 *     amount: NonNegativeAmountInput,
 *     side: 'debit'|'credit',
 * }
 * @phpstan-type NonNegativeAmountInput array{
 *     value: string,
 *     currency: 'EUR',
 * }
 * @phpstan-type StartBalanceAssetInput array{
 *     description: string,
 *     ledger_account_id: string,
 *     book_value: NonNegativeAmountInput,
 *     purchase_costs?: NonNegativeAmountInput|null,
 *     is_amortized: bool,
 *     duration_of_use_in_months: int,
 *     residual_value: NonNegativeAmountInput,
 * }
 * @phpstan-type StartDateInput array{
 *     start_date: string,
 *     from_other_administration?: bool,
 *     delete_transactions?: bool,
 * }
 */
class StartBalancesEndpoint extends BaseEndpoint
{
    /**
     * Add an asset to the start balance.
     *
     * Adds an asset that depreciates (bedrijfsmiddel) the organization owned before its
     * bookkeeping in jortt started, with what it was worth on the start balance date. It is
     * booked on `start_balance_date` and carried by an expense of type `asset`, which
     * `GET /v5/expenses` lists but `PUT /v5/expenses/{id}` does not change. It needs a start
     * balance that is being edited.
     *
     * The 422 answers to expect, by `details[].key`:
     *
     * - `is_invalid` (`params.invalid`) on `book_value`: it is 0, below `residual_value` or above
     * `purchase_costs`.
     * - `is_invalid` (`params.invalid`) on `ledger_account_id`: it is not an asset ledger account.
     * - `start_date_not_set`: set the start date with `PUT /v5/start_balances/start_date` first.
     * - `not_editing`: the start balance is finished. Open it with
     * `POST /v5/start_balances/start_editing` first.
     * - `operation.year_closed`: the start balance falls in a closed bookkeeping year.
     *
     * Required scope: `bookkeeping:admin`
     *
     * @param array<string, mixed> $data
     * @phpstan-param StartBalanceAssetInput $data
     */
    public function createAsset(array $data): StartBalanceAsset
    {
        return $this->requestResource(
            StartBalanceAsset::class,
            'POST',
            '/v5/start_balances/assets',
            body: $data,
        );
    }

    /**
     * Remove an asset from the start balance.
     *
     * Removes the asset and its expense. It needs a start balance that is being edited, else 422
     * `start_date_not_set` or `not_editing`.
     *
     * Required scope: `bookkeeping:admin`
     *
     * @param string $id Identifier of the asset.
     */
    public function deleteAsset(string $id): void
    {
        $this->client->request(
            'DELETE',
            $this->path('/v5/start_balances/assets/{id}', ['id' => $id]),
        );
    }

    /**
     * Finish the start balance.
     *
     * Closes the start balance for changes, once every amount is entered. One that is finished
     * already is answered as it is.
     *
     * The 422 answers to expect, by `details[].key`:
     *
     * - `start_date_not_set`: set the start date first.
     * - `bookings_before_start_date`: something is booked before the start date. Move the start
     * date back, or remove those bookings.
     * - `transactions_before_start_date`, `start_balances_still_moving`: the bank and Mollie
     * transactions are still being brought in line with the start date. Try again later.
     * - `start_balances_after_start_date`: a bank account, Mollie or another account such as savings
     * has a start balance dated after the start date, which has to be checked first.
     *
     * Required scope: `bookkeeping:admin`
     */
    public function finish(): StartBalances
    {
        return $this->requestResource(
            StartBalances::class,
            'POST',
            '/v5/start_balances/finish',
        );
    }

    /**
     * Get the start balance.
     *
     * The start balance (beginbalans) of the organization: the balance sheet its bookkeeping in
     * Jortt starts from. It is entered in this order:
     *
     * 1. Set the start date with `PUT /v5/start_balances/start_date`. A balance sheet per 31
     * December 2025 belongs to the start date `2026-01-01`.
     * 2. Enter the amounts. The `ledger_accounts` of this response are the ledger accounts that
     * take a start balance, each one amount, set with
     * `PUT /v5/start_balances/ledger_accounts/{ledger_account_id}`: unpaid sales invoices,
     * unpaid purchase invoices, VAT, stock, cash, equity, the accruals and deferrals
     * (overlopende posten: still to invoice, paid or received in advance, other amounts still
     * to receive or to pay), corporate income tax owed and the like, each as a total.
     * An asset that depreciates (bedrijfsmiddel) is not an amount on an account: add it with
     * `POST /v5/start_balances/assets`, on a ledger account of
     * `GET /v5/expenses/ledger_accounts/asset`.
     * 3. Finish with `POST /v5/start_balances/finish`.
     *
     * The two sides do not have to be equal: the difference between what is entered on the debit
     * and on the credit side is booked on the other reserves (overige reserves) of the equity, so
     * the balance sheet always balances. `GET /v5/reports/balance` (the `balance` link) shows the
     * result.
     *
     * Bank accounts and a connected Mollie account are not in `ledger_accounts`: their start
     * balance follows from the transactions they import.
     *
     * Required scope: `bookkeeping:admin`
     */
    public function get(): StartBalances
    {
        return $this->requestResource(
            StartBalances::class,
            'GET',
            '/v5/start_balances',
        );
    }

    /**
     * Get an asset of the start balance.
     *
     * Required scope: `bookkeeping:admin`
     *
     * @param string $id Identifier of the asset.
     */
    public function getAsset(string $id): StartBalanceAsset
    {
        return $this->requestResource(
            StartBalanceAsset::class,
            'GET',
            $this->path('/v5/start_balances/assets/{id}', ['id' => $id]),
        );
    }

    /**
     * Get the start balance of a ledger account.
     *
     * Required scope: `bookkeeping:admin`
     *
     * @param string $ledgerAccountId Identifier of the ledger account.
     */
    public function getLedgerAccount(string $ledgerAccountId): LedgerAccountStartBalance
    {
        return $this->requestResource(
            LedgerAccountStartBalance::class,
            'GET',
            $this->path('/v5/start_balances/ledger_accounts/{ledger_account_id}', ['ledger_account_id' => $ledgerAccountId]),
        );
    }

    /**
     * Set the start balance of a ledger account.
     *
     * Sets the amount a ledger account starts with, replacing what it held: a ledger account has
     * one start balance, so sending it again changes it. It is booked on `start_balance_date`; an
     * amount that was entered before the bookkeeping had a start date keeps the day it was booked
     * on. `0.00` clears it.
     *
     * Send the amount as the balance sheet shows it, never negative, with the side it stands on.
     * Unpaid sales invoices of €1,500 are `{"amount": {"value": "1500.00", "currency": "EUR"},
     * "side": "debit"}` on the account of the unpaid sales invoices; VAT owed of €420 is
     * `{"amount": {"value": "420.00", "currency": "EUR"}, "side": "credit"}` on the VAT account,
     * and VAT to reclaim of €420 the same amount with `"side": "debit"`.
     *
     * Only the accounts in `ledger_accounts` of `GET /v5/start_balances` take an amount; any other
     * is answered 404.
     *
     * The 422 answers to expect, by `details[].key`:
     *
     * - `is_invalid` (`params.invalid`) on `amount.value`: the amount is negative. Send the other
     * `side` instead.
     * - `start_date_not_set`: set the start date with `PUT /v5/start_balances/start_date` first.
     * - `not_editing`: the start balance is finished. Open it with
     * `POST /v5/start_balances/start_editing` first.
     * - `operation.year_closed`: the start balance falls in a closed bookkeeping year.
     *
     * Required scope: `bookkeeping:admin`
     *
     * @param string $ledgerAccountId Identifier of the ledger account.
     * @param array<string, mixed> $data
     * @phpstan-param LedgerAccountStartBalanceInput $data
     */
    public function setLedgerAccount(string $ledgerAccountId, array $data): LedgerAccountStartBalance
    {
        return $this->requestResource(
            LedgerAccountStartBalance::class,
            'PUT',
            $this->path('/v5/start_balances/ledger_accounts/{ledger_account_id}', ['ledger_account_id' => $ledgerAccountId]),
            body: $data,
        );
    }

    /**
     * Set the start date of the bookkeeping.
     *
     * Sets the first day of the bookkeeping in jortt, or moves it. The start balance is booked on
     * the day before, and what was entered already moves along. The first time also opens the
     * start balance for changes. Example: `{"start_date": "2026-01-01",
     * "from_other_administration": true}`.
     *
     * The 422 answers to expect, by `details[].key`:
     *
     * - `is_missing` (`params.invalid`) on `from_other_administration`: it is not answered yet.
     * - `is_invalid` (`params.invalid`) on `start_date`: it is not one of
     * `available_start_dates`, or not 1 January while `from_other_administration` is true, sent
     * now or answered before.
     * - `deletes_transactions`: bank or Mollie transactions before the new date would be deleted.
     * Send `delete_transactions` true to confirm.
     * - `not_editing`: the start balance is finished. Open it with
     * `POST /v5/start_balances/start_editing` first.
     * - `bookings_before_start_date`: something is booked before the new date, such as an invoice
     * or an expense. Choose an earlier date, or remove those bookings.
     * - `transactions_before_start_date`: an earlier move forward is still deleting transactions.
     * Try again later.
     * - `start_balances_entered`: `from_other_administration` is false while amounts were entered.
     * Set them to `0.00` first.
     * - `from_other_administration_not_asked`: the start date was derived from an existing
     * bookkeeping, which leaves the question unasked. Leave `from_other_administration` out.
     * - `operation.year_closed`: the start balance falls in a closed bookkeeping year.
     *
     * Required scope: `bookkeeping:admin`
     *
     * @param array<string, mixed> $data
     * @phpstan-param StartDateInput $data
     */
    public function setStartDate(array $data): StartBalances
    {
        return $this->requestResource(
            StartBalances::class,
            'PUT',
            '/v5/start_balances/start_date',
            body: $data,
        );
    }

    /**
     * Open the start balance for changes.
     *
     * Opens a finished start balance, so its start date and amounts can change again. One that is
     * being edited already is answered as it is. Finish it again with
     * `POST /v5/start_balances/finish`.
     *
     * - 422 `operation.year_closed`: the start balance falls in a closed bookkeeping year.
     *
     * Required scope: `bookkeeping:admin`
     */
    public function startEditing(): StartBalances
    {
        return $this->requestResource(
            StartBalances::class,
            'POST',
            '/v5/start_balances/start_editing',
        );
    }

    /**
     * Change an asset of the start balance.
     *
     * Replaces the asset with what is sent, the same fields as on create. It moves to the current
     * `start_balance_date` as well. It needs a start balance that is being edited, and is refused
     * with 422 `frozen` once the asset has a depreciation entered by hand.
     *
     * The 422 answers to expect, by `details[].key`:
     *
     * - `is_invalid` (`params.invalid`) on `book_value`: it is 0, below `residual_value` or above
     * `purchase_costs`.
     * - `is_invalid` (`params.invalid`) on `ledger_account_id`: it is not an asset ledger account.
     * - `start_date_not_set`: set the start date with `PUT /v5/start_balances/start_date` first.
     * - `not_editing`: the start balance is finished. Open it with
     * `POST /v5/start_balances/start_editing` first.
     * - `operation.year_closed`: the start balance falls in a closed bookkeeping year.
     *
     * Required scope: `bookkeeping:admin`
     *
     * @param string $id Identifier of the asset.
     * @param array<string, mixed> $data
     * @phpstan-param StartBalanceAssetInput $data
     */
    public function updateAsset(string $id, array $data): StartBalanceAsset
    {
        return $this->requestResource(
            StartBalanceAsset::class,
            'PUT',
            $this->path('/v5/start_balances/assets/{id}', ['id' => $id]),
            body: $data,
        );
    }
}
