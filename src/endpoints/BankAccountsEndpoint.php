<?php

declare(strict_types=1);

namespace JCIT\jortt\endpoints;

use JCIT\jortt\Page;
use JCIT\jortt\resources\BankAccount;
use JCIT\jortt\resources\BankAccountList;
use JCIT\jortt\resources\BankTransaction;
use JCIT\jortt\resources\BankTransactionMonths;
use JCIT\jortt\resources\PaymentMethodSource;

/**
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 *
 * @see https://developer.jortt.nl/#tag-bank-accounts
 *
 * @phpstan-type SetDescriptionInput array{
 *     description: string,
 * }
 */
class BankAccountsEndpoint extends BaseEndpoint
{
    /**
     * Get a bank account.
     *
     * Required scope: `bookkeeping:read`
     *
     * @param string $id Identifier of the bank account.
     */
    public function get(string $id): BankAccount
    {
        return $this->requestResource(
            BankAccount::class,
            'GET',
            $this->path('/v5/bank_accounts/{id}', ['id' => $id]),
        );
    }

    /**
     * List bank accounts.
     *
     * Every bank account of the organization, archived ones included, by IBAN and then bank.
     *
     * Required scope: `bookkeeping:read`
     */
    public function list(): BankAccountList
    {
        return $this->requestResource(
            BankAccountList::class,
            'GET',
            '/v5/bank_accounts',
        );
    }

    /**
     * List the months in which a bank account has transactions.
     *
     * The months with at least one transaction of the bank account, each as its first day, newest
     * first. A client uses them to offer only the periods that `date_from` and `date_till` of
     * `GET /v5/bank_accounts/{id}/bank_transactions` find transactions in.
     *
     * Required scope: `bookkeeping:read`
     *
     * @param string $id Identifier of the bank account.
     */
    public function listBankTransactionMonths(string $id): BankTransactionMonths
    {
        return $this->requestResource(
            BankTransactionMonths::class,
            'GET',
            $this->path('/v5/bank_accounts/{id}/bank_transactions/months', ['id' => $id]),
        );
    }

    /**
     * List the entities that can settle a bank transaction.
     *
     * The entities whose open amount can settle the bank transaction, such as an invoice or an
     * expense: those that pay the other way, booked within the last 24 months and outside a closed
     * year, ordered by how closely the amount matches. The number of suggestions is capped per kind
     * of entity, so the list holds the closest matches rather than everything outstanding. Register
     * the payment with `POST /v5/payments`, the transaction's `id` as `entity_id` and the entity's
     * `source_id`. Settling a transaction against them is bookkeeping, so the lookup needs
     * `bookkeeping:write`.
     *
     * Required scope: `bookkeeping:write`
     *
     * @param string $id Identifier of the bank account.
     * @param string $transactionId Identifier of the bank transaction.
     * @param int|null $page Page to return, starting at 1. Pages hold 30 entities.
     * @return Page<PaymentMethodSource>
     */
    public function listBankTransactionPaymentMethodSources(string $id, string $transactionId, ?int $page = null): Page
    {
        return $this->requestPage(
            PaymentMethodSource::class,
            $this->path('/v5/bank_accounts/{id}/bank_transactions/{transaction_id}/payment_methods/sources', ['id' => $id, 'transaction_id' => $transactionId]),
            query: [
                'page' => $page,
            ],
        );
    }

    /**
     * List the transactions of a bank account.
     *
     * The transactions of the bank account, newest first, 100 per page. The date filters include the
     * day they name, and a filter left out does not narrow the list.
     *
     * Required scope: `bookkeeping:read`
     *
     * @param string $id Identifier of the bank account.
     * @param string|null $dateFrom Only the transactions with a `date` on or after this day.
     * @param string|null $dateTill Only the transactions with a `date` on or before this day.
     * @param int|null $page Page to return, starting at 1.
     * @return Page<BankTransaction>
     */
    public function listBankTransactions(
        string $id,
        ?string $dateFrom = null,
        ?string $dateTill = null,
        ?int $page = null,
    ): Page {
        return $this->requestPage(
            BankTransaction::class,
            $this->path('/v5/bank_accounts/{id}/bank_transactions', ['id' => $id]),
            query: [
                'date_from' => $dateFrom,
                'date_till' => $dateTill,
                'page' => $page,
            ],
        );
    }

    /**
     * Set the description of a bank account.
     *
     * Gives the bank account a description of the organization's own. It replaces the one it has.
     *
     * Required scope: `bookkeeping:admin`
     *
     * @param string $id Identifier of the bank account.
     * @param array<string, mixed> $data
     * @phpstan-param SetDescriptionInput $data
     */
    public function setDescription(string $id, array $data): BankAccount
    {
        return $this->requestResource(
            BankAccount::class,
            'PUT',
            $this->path('/v5/bank_accounts/{id}/description', ['id' => $id]),
            body: $data,
        );
    }
}
