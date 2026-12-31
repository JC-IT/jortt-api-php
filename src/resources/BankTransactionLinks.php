<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The endpoints that act on the bank transaction, as HAL link objects.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class BankTransactionLinks extends BaseResource
{
    public function __construct(
        /**
         * The invoices, expenses and other entities whose open amount can settle the transaction. Needs
         * `bookkeeping:write`. Null when the transaction is not in the bookkeeping: nothing can settle it then.
         */
        public ?Link $payment_method_sources,
        /**
         * The payments registered on the transaction. Register one through `POST /v5/payments` with the transaction's
         * `id` as `entity_id`, and deregister one through `DELETE /v5/payments/{id}`. Null when the transaction is not
         * in the bookkeeping: no payment can be registered on it then.
         */
        public ?Link $payments,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            payment_method_sources: isset($data['payment_method_sources']) ? Link::fromArray($data['payment_method_sources']) : null,
            payments: isset($data['payments']) ? Link::fromArray($data['payments']) : null,
        );
    }
}
