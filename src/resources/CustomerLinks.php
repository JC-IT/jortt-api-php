<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The endpoints that act on the customer, as HAL link objects.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class CustomerLinks extends BaseResource
{
    public function __construct(
        /**
         * This customer. `GET` reads it, `PUT` on the same `href` replaces it and `DELETE` archives it (422
         * `already_deleted` when it is archived already).
         */
        public Link $self,
        /**
         * `PUT` `{"archived": true}` here to archive the customer, or `false` to restore it.
         */
        public Link $archived,
        /**
         * What the customer has been invoiced in total, what of it is still open and what is overdue.
         */
        public Link $totals,
        /**
         * The VAT percentages an invoice or estimate for the customer may carry today: the values the `vat` of a line
         * accepts.
         */
        public Link $vat_percentages,
        /**
         * `POST` here to mail the customer a request for a direct debit mandate through Mollie. Null when the request
         * would be refused: the customer has no `email` (fix by setting one with `PUT`), or the organization has no
         * Mollie connection or no plan that includes direct debit. The request can still be refused with 422
         * `not_enabled` or `missing_payment_method` when the Mollie account offers no payment method for direct debit.
         * It is not refused while a mandate is requested or accepted: it mails a new request and
         * `mollie_direct_debit_status` goes back to `mollie_direct_debit_requested`.
         */
        public ?Link $direct_debit_mandate,
        /**
         * The ledger accounts the `default_ledger_account_id` of the customer takes.
         */
        public Link $ledger_accounts,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            self: Link::fromArray($data['self'] ?? null),
            archived: Link::fromArray($data['archived'] ?? null),
            totals: Link::fromArray($data['totals'] ?? null),
            vat_percentages: Link::fromArray($data['vat_percentages'] ?? null),
            direct_debit_mandate: isset($data['direct_debit_mandate']) ? Link::fromArray($data['direct_debit_mandate']) : null,
            ledger_accounts: Link::fromArray($data['ledger_accounts'] ?? null),
        );
    }
}
