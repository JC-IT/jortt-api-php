<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The endpoints that act on the invoice, as HAL link objects. A link that does not apply to the invoice in its current
 * state is null.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class InvoiceLinks extends BaseResource
{
    public function __construct(
        /**
         * This invoice. `GET` reads it; while it is a draft, `PUT` on the same `href` replaces it and `DELETE` deletes
         * it.
         */
        public Link $self,
        /**
         * The customer the invoice is for. Null while a draft has none.
         */
        public ?Link $customer,
        /**
         * `POST` a `send_method` here to send the invoice, or to mail a sent one again. Null while a Peppol delivery is
         * in process or has succeeded, when nothing can be sent again.
         */
        public ?Link $send,
        /**
         * `POST` here to create a draft with the customer, lines and texts of the invoice. Null while the invoice is a
         * draft.
         */
        public ?Link $copy,
        /**
         * `POST` here to create a credit invoice that reverses every line. Null while the invoice is a draft, and while
         * `possible_actions` lacks `credit`, as for a paid credit invoice.
         */
        public ?Link $credit,
        /**
         * The invoice this one credits. Null unless the invoice is a credit invoice.
         */
        public ?Link $credited_invoice,
        /**
         * `PUT` the `label_ids` here to replace the labels of the invoice, sent or not. It answers the invoice.
         */
        public Link $labels,
        /**
         * Where to get a URL for the PDF of the invoice. Null while the invoice has no PDF, which is rendered when it
         * is sent.
         */
        public ?Link $download,
        /**
         * The number the invoice would get if it were sent now. Null once it is sent and has its number.
         */
        public ?Link $next_possible_invoice_number,
        /**
         * The subject, body and attachments an email send uses unless the send call overrides them.
         */
        public Link $send_settings,
        /**
         * Lines to suggest for the invoice from your articles and invoiced lines; add `?query=` with the text to search
         * for. Null while the invoice has no customer.
         */
        public ?Link $line_item_suggestions,
        /**
         * The ledger accounts a line can be booked on, the values its `ledger_account_id` takes, and the account a line
         * without one is booked on.
         */
        public Link $ledger_accounts,
        /**
         * The ledger accounts a payment of the invoice can be registered on. Null while the invoice is a draft.
         */
        public ?Link $payment_method_ledger_accounts,
        /**
         * The bank transactions and other entities whose open amount can settle the invoice. Needs `bookkeeping:write`.
         * Null until the invoice is booked, which happens once it is sent, so always null for a draft.
         */
        public ?Link $payment_method_sources,
        /**
         * The payments registered on the invoice. Needs `bookkeeping:read`. Null until the invoice is booked, so always
         * null for a draft.
         */
        public ?Link $payments,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            self: Link::fromArray($data['self'] ?? null),
            customer: isset($data['customer']) ? Link::fromArray($data['customer']) : null,
            send: isset($data['send']) ? Link::fromArray($data['send']) : null,
            copy: isset($data['copy']) ? Link::fromArray($data['copy']) : null,
            credit: isset($data['credit']) ? Link::fromArray($data['credit']) : null,
            credited_invoice: isset($data['credited_invoice']) ? Link::fromArray($data['credited_invoice']) : null,
            labels: Link::fromArray($data['labels'] ?? null),
            download: isset($data['download']) ? Link::fromArray($data['download']) : null,
            next_possible_invoice_number: isset($data['next_possible_invoice_number']) ? Link::fromArray($data['next_possible_invoice_number']) : null,
            send_settings: Link::fromArray($data['send_settings'] ?? null),
            line_item_suggestions: isset($data['line_item_suggestions']) ? Link::fromArray($data['line_item_suggestions']) : null,
            ledger_accounts: Link::fromArray($data['ledger_accounts'] ?? null),
            payment_method_ledger_accounts: isset($data['payment_method_ledger_accounts']) ? Link::fromArray($data['payment_method_ledger_accounts']) : null,
            payment_method_sources: isset($data['payment_method_sources']) ? Link::fromArray($data['payment_method_sources']) : null,
            payments: isset($data['payments']) ? Link::fromArray($data['payments']) : null,
        );
    }
}
