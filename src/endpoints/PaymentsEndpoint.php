<?php

declare(strict_types=1);

namespace JCIT\jortt\endpoints;

use JCIT\jortt\resources\Payment;
use JCIT\jortt\resources\PaymentList;

/**
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 *
 * @see https://developer.jortt.nl/#tag-payments
 *
 * @phpstan-type AmountInput array{
 *     value: string,
 *     currency: 'EUR',
 * }
 * @phpstan-type RegisterPaymentInput array{
 *     entity_id: string,
 *     amount: AmountInput,
 *     book_date?: string,
 *     ledger_account_id?: string,
 *     source_id?: string,
 *     description?: string,
 * }
 */
class PaymentsEndpoint extends BaseEndpoint
{
    /**
     * Deregister a payment.
     *
     * Deregisters the payment from both entities it links. Its `id` is in the answer of the registration
     * and in `GET /v5/payments?entity_id=`.
     *
     * - 422 `operation.year_closed` when the payment involves a bank transaction in a closed bookkeeping
     * year.
     *
     * Required scope: `bookkeeping:write`
     *
     * @param string $id Identifier of the payment.
     */
    public function deregister(string $id): void
    {
        $this->client->request(
            'DELETE',
            $this->path('/v5/payments/{id}', ['id' => $id]),
        );
    }

    /**
     * List the payments of an entity.
     *
     * The payments registered on the entity named by `entity_id`, such as an invoice, an expense or a
     * bank transaction, in the order they were registered. Each carries its `id`, and either the
     * `ledger_account_id` or the `source_id` it was paid from. A payment between two entities is listed
     * on both, under the same `id`.
     *
     * Required scope: `bookkeeping:read`
     *
     * @param string $entityId Identifier of the entity the payments are registered on.
     */
    public function list(string $entityId): PaymentList
    {
        return $this->requestResource(
            PaymentList::class,
            'GET',
            '/v5/payments',
            query: [
                'entity_id' => $entityId,
            ],
        );
    }

    /**
     * Register a payment.
     *
     * Registers a payment on the entity named by `entity_id`, from either a ledger account
     * (`ledger_account_id`) or another entity (`source_id`), reconciling the two. The ledger accounts an
     * invoice or expense can be paid from are behind its `_links.payment_method_ledger_accounts`, the
     * entities that can settle it behind `_links.payment_method_sources`. The amount has the sign of
     * the entity being paid, so paying a cost or an invoice of `121.00` takes `121.00`:
     * `{"entity_id": "...", "amount": {"value": "121.00", "currency": "EUR"}, "ledger_account_id": "..."}`.
     *
     * - 404 `resource.not_found` when `entity_id`, `source_id` or `ledger_account_id` names nothing.
     * - 422 `params.invalid` when both or neither of `ledger_account_id` and `source_id` are sent, the
     * amount is zero, or `source_id` names the entity being paid.
     * - 422 `operation.invalid` with the detail `ledger_account_is_not_a_payment_method`
     * when the ledger account is not one the entity can be paid from, and
     * `booking_amount_has_wrong_sign` when the amount has the sign opposite to the entity's.
     * - 422 `operation.year_closed` when the payment falls in a closed bookkeeping year.
     * - 422 `operation.invalid` with the detail `not_booked` when nothing would be booked: the entity is
     * paid in full already, or the source cannot pay it.
     *
     * Required scope: `bookkeeping:write`
     *
     * @param array<string, mixed> $data
     * @phpstan-param RegisterPaymentInput $data
     */
    public function register(array $data): Payment
    {
        return $this->requestResource(
            Payment::class,
            'POST',
            '/v5/payments',
            body: $data,
        );
    }
}
