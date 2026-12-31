<?php

declare(strict_types=1);

namespace JCIT\jortt\endpoints;

use JCIT\jortt\Page;
use JCIT\jortt\resources\PayrollJournalEntry;

/**
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 *
 * @see https://developer.jortt.nl/#tag-payroll-journal-entries
 *
 * @phpstan-type AmountInput array{
 *     value: string,
 *     currency: 'EUR',
 * }
 * @phpstan-type MonthPayrollJournalEntryInput array{
 *     bruto_loon: AmountInput,
 *     werkgeversdeel_sociale_lasten?: AmountInput|null,
 *     werkgeversdeel_pensioenkosten?: AmountInput|null,
 *     reservering_vakantiegeld?: AmountInput|null,
 *     reservering_eindejaarsuitkering?: AmountInput|null,
 *     onbelaste_reiskostenvergoedingen?: AmountInput|null,
 *     onbelaste_vergoedingen_gericht_vrijgesteld?: AmountInput|null,
 *     onbelaste_vergoedingen_wkr?: AmountInput|null,
 *     declaraties_algemeen?: AmountInput|null,
 *     declaraties_kantoorkosten?: AmountInput|null,
 *     declaraties_lunch_en_diner_representatiekosten?: AmountInput|null,
 *     declaraties_reiskosten?: AmountInput|null,
 *     declaraties_auto_en_transportkosten?: AmountInput|null,
 *     declaraties_verkoopkosten?: AmountInput|null,
 *     eindheffing_wkr?: AmountInput|null,
 *     pseudo_eindheffing_fossiele_autos?: AmountInput|null,
 *     netto_inhoudingen?: AmountInput|null,
 *     afdrachtvermindering_speur_en_ontwikkelingswerk?: AmountInput|null,
 *     te_betalen_nettolonen: AmountInput,
 *     te_betalen_sociale_lasten_loonbelasting?: AmountInput|null,
 *     te_betalen_pensioenpremies?: AmountInput|null,
 *     te_betalen_vakantiegeld?: AmountInput|null,
 *     te_betalen_eindejaarsuitkering?: AmountInput|null,
 *     te_betalen_loonbeslag?: AmountInput|null,
 * }
 * @phpstan-type PayrollJournalEntryInput array{
 *     period_date: string,
 *     bruto_loon: AmountInput,
 *     werkgeversdeel_sociale_lasten?: AmountInput|null,
 *     werkgeversdeel_pensioenkosten?: AmountInput|null,
 *     reservering_vakantiegeld?: AmountInput|null,
 *     reservering_eindejaarsuitkering?: AmountInput|null,
 *     onbelaste_reiskostenvergoedingen?: AmountInput|null,
 *     onbelaste_vergoedingen_gericht_vrijgesteld?: AmountInput|null,
 *     onbelaste_vergoedingen_wkr?: AmountInput|null,
 *     declaraties_algemeen?: AmountInput|null,
 *     declaraties_kantoorkosten?: AmountInput|null,
 *     declaraties_lunch_en_diner_representatiekosten?: AmountInput|null,
 *     declaraties_reiskosten?: AmountInput|null,
 *     declaraties_auto_en_transportkosten?: AmountInput|null,
 *     declaraties_verkoopkosten?: AmountInput|null,
 *     eindheffing_wkr?: AmountInput|null,
 *     pseudo_eindheffing_fossiele_autos?: AmountInput|null,
 *     netto_inhoudingen?: AmountInput|null,
 *     afdrachtvermindering_speur_en_ontwikkelingswerk?: AmountInput|null,
 *     te_betalen_nettolonen: AmountInput,
 *     te_betalen_sociale_lasten_loonbelasting?: AmountInput|null,
 *     te_betalen_pensioenpremies?: AmountInput|null,
 *     te_betalen_vakantiegeld?: AmountInput|null,
 *     te_betalen_eindejaarsuitkering?: AmountInput|null,
 *     te_betalen_loonbeslag?: AmountInput|null,
 * }
 */
class PayrollJournalEntriesEndpoint extends BaseEndpoint
{
    /**
     * Create a payroll journal entry.
     *
     * Books the payroll of one month from an external payroll administration. A month holds one
     * payroll journal entry, so this fails when the month has one already; `PUT` on
     * `/payroll/journal_entries/months/{date}` books the month whether or not it has one.
     *
     * Every amount is a positive number, and the debit amounts must add up to the credit amounts.
     * Gross wages of €3000 and €500 of employer's social charges, against €2200 of net wages to pay
     * and €1300 of payroll tax and social charges to pay, is 3500 on both sides:
     *
     * ```json
     * {
     * "period_date": "2026-03-01",
     * "bruto_loon": {"value": "3000.00", "currency": "EUR"},
     * "werkgeversdeel_sociale_lasten": {"value": "500.00", "currency": "EUR"},
     * "te_betalen_nettolonen": {"value": "2200.00", "currency": "EUR"},
     * "te_betalen_sociale_lasten_loonbelasting": {"value": "1300.00", "currency": "EUR"}
     * }
     * ```
     *
     * Fails with 422 and:
     * - `operation.invalid` with detail `unbalanced` on `body`: the debit and the credit amounts do
     * not add up to the same total. Correct the amounts.
     * - `operation.year_closed`: the month lies in a closed year, which has to be reopened first.
     * - `operation.invalid` with detail `period_exists`: the month has a payroll
     * journal entry already. Set it with the `PUT`, or delete it first.
     * - `params.invalid` on `period_date`: it is not the first day of a month, such as `2026-03-15`.
     * Send `2026-03-01` for March.
     *
     * A payroll journal entry holds only what the payroll itself costs. Jortt books an expense or a
     * trip the employee claims in jortt from that claim: the cost on its own ledger account, the
     * reimbursement as a payable on Nettoloon. Leave those amounts out here, both the cost lines
     * (`declaraties_*`, `onbelaste_reiskostenvergoedingen`) and the reimbursement inside
     * `te_betalen_nettolonen`. Entering them books the cost twice and leaves Nettoloon open for the
     * reimbursed amount once the wages are paid.
     *
     * Required scope: `payroll:admin` or `bookkeeping:write`
     *
     * @param array<string, mixed> $data
     * @phpstan-param PayrollJournalEntryInput $data
     */
    public function create(array $data): PayrollJournalEntry
    {
        return $this->requestResource(
            PayrollJournalEntry::class,
            'POST',
            '/v5/payroll/journal_entries',
            body: $data,
        );
    }

    /**
     * Delete a payroll journal entry.
     *
     * Deletes the payroll journal entry and its booking. A month in a closed year is refused with 422
     * `operation.year_closed`; open the year first.
     *
     * Required scope: `payroll:admin` or `bookkeeping:write`
     *
     * @param string $id Identifier of the payroll journal entry.
     */
    public function delete(string $id): void
    {
        $this->client->request(
            'DELETE',
            $this->path('/v5/payroll/journal_entries/{id}', ['id' => $id]),
        );
    }

    /**
     * Get a payroll journal entry.
     *
     * The payroll journal entry with its amounts, as it is booked.
     *
     * Required scope: `payroll:read` or `bookkeeping:read`
     *
     * @param string $id Identifier of the payroll journal entry.
     */
    public function get(string $id): PayrollJournalEntry
    {
        return $this->requestResource(
            PayrollJournalEntry::class,
            'GET',
            $this->path('/v5/payroll/journal_entries/{id}', ['id' => $id]),
        );
    }

    /**
     * List payroll journal entries.
     *
     * The payroll journal entries of one year, newest month first. Without `year` the current
     * year is listed.
     *
     * Required scope: `payroll:read` or `bookkeeping:read`
     *
     * @param int|null $year The year to list the payroll journal entries of. Defaults to the current year.
     * @param int|null $page Page to return. Defaults to the first.
     * @return Page<PayrollJournalEntry>
     */
    public function list(?int $year = null, ?int $page = null): Page
    {
        return $this->requestPage(
            PayrollJournalEntry::class,
            '/v5/payroll/journal_entries',
            query: [
                'year' => $year,
                'page' => $page,
            ],
        );
    }

    /**
     * Set the payroll journal entry of a month.
     *
     * Books the payroll of the month: creates its payroll journal entry when the month has none, and
     * otherwise replaces the amounts of the one it has, where an amount left out is cleared. Sending
     * the same body twice leaves the same payroll journal entry, so no identifier has to be looked up
     * first. The body is the one creating takes, without `period_date`.
     *
     * Fails with 422 and:
     * - `operation.invalid` with detail `unbalanced` on `body`: the debit and the credit amounts do
     * not add up to the same total. Correct the amounts.
     * - `operation.year_closed`: the month lies in a closed year, which has to be reopened first.
     * - `params.invalid` on `date`: it is not the first day of a month, such as `2026-03-15`. Send
     * `2026-03-01` for March.
     *
     * A payroll journal entry holds only what the payroll itself costs. Jortt books an expense or a
     * trip the employee claims in jortt from that claim: the cost on its own ledger account, the
     * reimbursement as a payable on Nettoloon. Leave those amounts out here, both the cost lines
     * (`declaraties_*`, `onbelaste_reiskostenvergoedingen`) and the reimbursement inside
     * `te_betalen_nettolonen`. Entering them books the cost twice and leaves Nettoloon open for the
     * reimbursed amount once the wages are paid.
     *
     * Required scope: `payroll:admin` or `bookkeeping:write`
     *
     * @param string $date First day of the month to book, e.g. `2026-03-01`; any other day is refused.
     * @param array<string, mixed> $data
     * @phpstan-param MonthPayrollJournalEntryInput $data
     */
    public function setMonth(string $date, array $data): PayrollJournalEntry
    {
        return $this->requestResource(
            PayrollJournalEntry::class,
            'PUT',
            $this->path('/v5/payroll/journal_entries/months/{date}', ['date' => $date]),
            body: $data,
        );
    }
}
