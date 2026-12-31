<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The endpoints that act on the expense, as HAL link objects.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class ExpenseLinks extends BaseResource
{
    public function __construct(
        /**
         * This expense. `GET` reads it; `PUT` on the same `href` replaces it and `DELETE` deletes it, with `force=true`
         * when it is approved.
         */
        public Link $self,
        /**
         * `POST` a `receipt_id` here to attach a receipt from the inbox, and `DELETE` it to take the receipt off, back
         * to the inbox. `PUT` on the expense leaves the receipt alone, so this is the only way to change it.
         */
        public Link $receipt,
        /**
         * The ledger accounts a payment of the expense can be registered on.
         */
        public Link $payment_method_ledger_accounts,
        /**
         * The bank transactions and other entities whose open amount can settle the expense. Needs `bookkeeping:write`.
         * Null when the expense is not in the bookkeeping: nothing can settle it then.
         */
        public ?Link $payment_method_sources,
        /**
         * The payments registered on the expense. Needs `bookkeeping:read`. Null when the expense is not in the
         * bookkeeping: no payment can be registered on it then.
         */
        public ?Link $payments,
        /**
         * The ledger accounts an expense of this type can be booked on, with their names: the values
         * `ledger_account_id` accepts. Null for an expense without a type.
         */
        public ?Link $ledger_accounts,
        /**
         * The VAT percentages valid for the expense on its `delivery_period`, or its `vat_date` when it has none: the
         * high and low rates to work out `vat_line_items` with. Ask the same endpoint with another `delivery_date` when
         * that date changes. Null for a balance booking, which carries no VAT, and for an expense without a type.
         */
        public ?Link $vat_rates,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            self: Link::fromArray($data['self'] ?? null),
            receipt: Link::fromArray($data['receipt'] ?? null),
            payment_method_ledger_accounts: Link::fromArray($data['payment_method_ledger_accounts'] ?? null),
            payment_method_sources: isset($data['payment_method_sources']) ? Link::fromArray($data['payment_method_sources']) : null,
            payments: isset($data['payments']) ? Link::fromArray($data['payments']) : null,
            ledger_accounts: isset($data['ledger_accounts']) ? Link::fromArray($data['ledger_accounts']) : null,
            vat_rates: isset($data['vat_rates']) ? Link::fromArray($data['vat_rates']) : null,
        );
    }
}
