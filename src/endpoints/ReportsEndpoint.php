<?php

declare(strict_types=1);

namespace JCIT\jortt\endpoints;

use JCIT\jortt\resources\BalanceReport;
use JCIT\jortt\resources\BalanceSummary;
use JCIT\jortt\resources\BtwSummary;
use JCIT\jortt\resources\CashAndBankSummary;
use JCIT\jortt\resources\InvoicesSummary;
use JCIT\jortt\resources\ProfitAndLossReport;
use JCIT\jortt\resources\ProfitAndLossSummary;
use JCIT\jortt\resources\TodoCounts;

/**
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 *
 * @see https://developer.jortt.nl/#tag-reports
 */
class ReportsEndpoint extends BaseEndpoint
{
    /**
     * Balance report.
     *
     * The assets, the liabilities and the equity at the end of a period, per balance item and
     * ledger account: a position on the date `as_of_date` rather than a sum over the period.
     * `year` alone draws it up at the end of the calendar year, with `quarter` or `month` at the
     * end of that quarter or month. Labels do not apply: a balance filtered by label would no
     * longer balance.
     *
     * Every amount is an `amount` that is never negative and the `side` it stands on.
     * `total_debit` and `total_credit` are always equal.
     *
     * - 422 `params.invalid` for a `year` after next year and for `quarter` and `month` together.
     *
     * Required scope: `bookkeeping:read`
     *
     * @param int $year Calendar year of the period, from 2006 up to and including next year.
     * @param int|null $quarter Narrow the period down to this quarter.
     * @param int|null $month Narrow the period down to this month. Cannot be combined with `quarter`.
     */
    public function getBalance(int $year, ?int $quarter = null, ?int $month = null): BalanceReport
    {
        return $this->requestResource(
            BalanceReport::class,
            'GET',
            '/v5/reports/balance',
            query: [
                'year' => $year,
                'quarter' => $quarter,
                'month' => $month,
            ],
        );
    }

    /**
     * Balance summary.
     *
     * The balance sheet totals of a year, drawn up at its last day, or at the last day of
     * `to_month` to see the year so far.
     *
     * Required scope: `bookkeeping:read`
     *
     * @param int|null $year Year to draw up the balance for. Defaults to the current year.
     * @param int|null $toMonth Draw the balance up at the last day of this month of the year instead of at its last day.
     */
    public function getBalanceSummary(?int $year = null, ?int $toMonth = null): BalanceSummary
    {
        return $this->requestResource(
            BalanceSummary::class,
            'GET',
            '/v5/reports/dashboard/balance',
            query: [
                'year' => $year,
                'to_month' => $toMonth,
            ],
        );
    }

    /**
     * VAT (btw) summary.
     *
     * The most recent VAT declaration periods and the VAT owed over each.
     *
     * Required scope: `bookkeeping:read`
     */
    public function getBtwSummary(): BtwSummary
    {
        return $this->requestResource(
            BtwSummary::class,
            'GET',
            '/v5/reports/dashboard/btw',
        );
    }

    /**
     * Cash and bank summary.
     *
     * The bookkept balances of the bank accounts, cash and other liquid assets. The
     * balances are kept per month, so entries dated later in the current month are
     * already included.
     *
     * The organization can save an order for the bank accounts, the cash and the liquid assets
     * together. `position` of a bank account and of a liquid asset, and `cash_position`, give the
     * place of each in that order: sort the three together on it to list them as one. Without a
     * saved order the bank accounts come first, then the cash, then the liquid assets. An account
     * added after the order was saved comes after the accounts the order names.
     *
     * Required scope: `bookkeeping:read`
     */
    public function getCashAndBankSummary(): CashAndBankSummary
    {
        return $this->requestResource(
            CashAndBankSummary::class,
            'GET',
            '/v5/reports/dashboard/cash_and_bank',
        );
    }

    /**
     * Invoices summary.
     *
     * Totals over the organization's invoices: sent in a year, outstanding and overdue
     * as of today.
     *
     * Required scope: `bookkeeping:read`
     *
     * @param int|null $year Calendar year the sent totals cover. Defaults to the current year.
     */
    public function getInvoicesSummary(?int $year = null): InvoicesSummary
    {
        return $this->requestResource(
            InvoicesSummary::class,
            'GET',
            '/v5/reports/dashboard/invoices',
            query: [
                'year' => $year,
            ],
        );
    }

    /**
     * Profit and loss report.
     *
     * The revenue and the costs booked in a period, per section and ledger account, and the profit
     * that follows from them. `year` alone covers the calendar year, with `quarter` or `month` one
     * quarter or month of it, and with `cumulative` the year up to and including that quarter or month:
     * `period` then starts at 1 January, and its `cycle` names what it ends with.
     *
     * Every amount is an `amount` that is never negative and the `side` it stands on. A section
     * usually stands on the side it is booked on; one credited back more than it was booked stands
     * on the other side. A profit stands on the credit side, a loss on the debit side.
     *
     * - 422 `params.invalid` for a `year` after next year, for `quarter` and `month` together, for
     * `cumulative` without either of them, and for a label in `label_ids` that is not one of the
     * organization's.
     *
     * Required scope: `bookkeeping:read`
     *
     * @param int $year Calendar year of the period, from 2006 up to and including next year.
     * @param int|null $quarter Narrow the period down to this quarter.
     * @param int|null $month Narrow the period down to this month. Cannot be combined with `quarter`.
     * @param bool|null $cumulative With `quarter` or `month`: let the period run from 1 January of the year through the end of that quarter or month, rather than cover it alone. `quarter` 2 then gives the first half of the year. Defaults to false.
     * @param list<string>|null $labelIds Only the bookings carrying one of these labels, as listed by `GET /v5/labels`.
     */
    public function getProfitAndLoss(
        int $year,
        ?int $quarter = null,
        ?int $month = null,
        ?bool $cumulative = null,
        ?array $labelIds = null,
    ): ProfitAndLossReport {
        return $this->requestResource(
            ProfitAndLossReport::class,
            'GET',
            '/v5/reports/profit_and_loss',
            query: [
                'year' => $year,
                'quarter' => $quarter,
                'month' => $month,
                'cumulative' => $cumulative,
                'label_ids[]' => $labelIds,
            ],
        );
    }

    /**
     * Profit and loss summary.
     *
     * Total revenue, costs and result over a year, or over the year up to and including
     * `to_month` to see the year so far.
     *
     * Required scope: `bookkeeping:read`
     *
     * @param int|null $year Year the totals cover. Defaults to the current year.
     * @param int|null $toMonth Cover the year only up to and including this month.
     */
    public function getProfitAndLossSummary(?int $year = null, ?int $toMonth = null): ProfitAndLossSummary
    {
        return $this->requestResource(
            ProfitAndLossSummary::class,
            'GET',
            '/v5/reports/dashboard/profit_and_loss',
            query: [
                'year' => $year,
                'to_month' => $toMonth,
            ],
        );
    }

    /**
     * Todo counts.
     *
     * Counts of the organization's open todos, one entry per todo kind that has any.
     * Todo kinds the organization's plan does not expose are left out, as are snoozed todos
     * and the general todos: learning, tutorials, organization data, bank connection,
     * personalize invoice, settings, mobile app and two-factor authentication. A self-registered
     * client sees only the kinds of the domains it was granted, any other client the kinds of the domains
     * its scopes name.
     *
     * Required scope: `bookkeeping:read`
     */
    public function getTodoCounts(): TodoCounts
    {
        return $this->requestResource(
            TodoCounts::class,
            'GET',
            '/v5/reports/dashboard/todos/counts',
        );
    }
}
