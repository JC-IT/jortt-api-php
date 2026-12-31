<?php

declare(strict_types=1);

namespace JCIT\jortt\endpoints;

use JCIT\jortt\Page;
use JCIT\jortt\resources\Budget;
use JCIT\jortt\resources\MonthBudgets;

/**
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 *
 * @see https://developer.jortt.nl/#tag-budgets
 *
 * @phpstan-type AmountInput array{
 *     value: string,
 *     currency: 'EUR',
 * }
 * @phpstan-type BudgetAmountInput array{
 *     amount: AmountInput,
 * }
 * @phpstan-type BudgetInput array{
 *     ledger_account_id: string,
 *     date: string,
 *     amount: AmountInput,
 * }
 * @phpstan-type MonthBudgetInput array{
 *     ledger_account_id: string,
 *     amount: AmountInput,
 * }
 * @phpstan-type MonthBudgetsInput array{
 *     budgets: list<MonthBudgetInput>,
 *     removed_ledger_account_ids?: list<string>,
 * }
 */
class BudgetsEndpoint extends BaseEndpoint
{
    /**
     * Create a budget.
     *
     * Budgets a category for one month. A category can be budgeted once per month; a second
     * budget for the same category and month is rejected with `operation.invalid`, as is a
     * category outside the revenue and cost categories of the profit and loss statement.
     *
     * Required scope: `bookkeeping:admin`
     *
     * @param array<string, mixed> $data
     * @phpstan-param BudgetInput $data
     */
    public function create(array $data): Budget
    {
        return $this->requestResource(
            Budget::class,
            'POST',
            '/v5/budgets',
            body: $data,
        );
    }

    /**
     * Delete a budget.
     *
     * Required scope: `bookkeeping:admin`
     *
     * @param string $id Identifier of the budget.
     */
    public function delete(string $id): void
    {
        $this->client->request(
            'DELETE',
            $this->path('/v5/budgets/{id}', ['id' => $id]),
        );
    }

    /**
     * Get a budget.
     *
     * Required scope: `bookkeeping:admin`
     *
     * @param string $id Identifier of the budget.
     */
    public function get(string $id): Budget
    {
        return $this->requestResource(
            Budget::class,
            'GET',
            $this->path('/v5/budgets/{id}', ['id' => $id]),
        );
    }

    /**
     * List budgets.
     *
     * The budgets of the organization, newest month first and within a month in the order
     * of the categories.
     *
     * Required scope: `bookkeeping:admin`
     *
     * @param int|null $year Only the budgets of months in this year.
     * @param string|null $ledgerAccountId Only the budgets of this category.
     * @param int|null $page Page to return. Defaults to the first.
     * @return Page<Budget>
     */
    public function list(?int $year = null, ?string $ledgerAccountId = null, ?int $page = null): Page
    {
        return $this->requestPage(
            Budget::class,
            '/v5/budgets',
            query: [
                'year' => $year,
                'ledger_account_id' => $ledgerAccountId,
                'page' => $page,
            ],
        );
    }

    /**
     * Set the budgets of a month.
     *
     * Creates or updates the budgets listed and removes those of the categories named in
     * `removed_ledger_account_ids`, in one go. Budgets of the month that are neither listed
     * nor named are left alone. Answers with every budget the month holds afterwards.
     *
     * Required scope: `bookkeeping:admin`
     *
     * @param string $date First day of the month, e.g. `2026-03-01`; any other day is refused.
     * @param array<string, mixed> $data
     * @phpstan-param MonthBudgetsInput $data
     */
    public function setMonth(string $date, array $data): MonthBudgets
    {
        return $this->requestResource(
            MonthBudgets::class,
            'PATCH',
            $this->path('/v5/budgets/months/{date}', ['date' => $date]),
            body: $data,
        );
    }

    /**
     * Change the amount of a budget.
     *
     * Required scope: `bookkeeping:admin`
     *
     * @param string $id Identifier of the budget.
     * @param array<string, mixed> $data
     * @phpstan-param BudgetAmountInput $data
     */
    public function update(string $id, array $data): Budget
    {
        return $this->requestResource(
            Budget::class,
            'PUT',
            $this->path('/v5/budgets/{id}', ['id' => $id]),
            body: $data,
        );
    }
}
