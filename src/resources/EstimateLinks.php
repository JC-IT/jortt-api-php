<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The endpoints that act on the estimate, as HAL link objects. A link that does not apply to the estimate in its
 * current state is null.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class EstimateLinks extends BaseResource
{
    public function __construct(
        /**
         * This estimate. `GET` reads it, `PUT` on the same `href` updates it and `DELETE` deletes it.
         */
        public Link $self,
        /**
         * The customer the estimate is for. Null while a draft has none.
         */
        public ?Link $customer,
        /**
         * `POST` a `send_method` here to send the estimate. Null once it is sent, until an update changes its customer,
         * tradename, reference, lines or discounts: that makes it a draft, to go out as its next version.
         */
        public ?Link $send,
        /**
         * `POST` here to create a draft with the customer, lines, discounts and texts of the estimate. Null while the
         * estimate has no customer.
         */
        public ?Link $copy,
        /**
         * `POST` here to mark the estimate as accepted by the customer. Null while it was never sent, while it is a
         * draft because an update changed it after it was sent (send that version first), and once it is accepted or
         * signed.
         */
        public ?Link $accept,
        /**
         * `POST` here, with the `comment` of the customer, to mark the estimate as rejected. Null while it was never
         * sent, while it is a draft because an update changed it after it was sent (send that version first), and once
         * it is rejected or signed.
         */
        public ?Link $reject,
        /**
         * `POST` here to create a draft invoice from the estimate, whether or not it was sent. Null once it is
         * invoiced.
         */
        public ?Link $invoice,
        /**
         * Where to get a URL for the PDF of the most recent sent version; add `?version=` for an earlier one. Null
         * while the estimate was never sent.
         */
        public ?Link $download,
        /**
         * The subject, body and attachments an email send uses unless the send call overrides them.
         */
        public Link $send_settings,
        /**
         * Lines to suggest for the estimate from your articles and invoiced lines; add `?query=` with the text to
         * search for. Null while the estimate has no customer.
         */
        public ?Link $line_item_suggestions,
        /**
         * The revenue ledger accounts of the organization. An estimate line takes no `ledger_account_id`: it is booked
         * on the default ledger account of the customer, or on the revenue account for invoices when the customer has
         * none.
         */
        public Link $ledger_accounts,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            self: Link::fromArray($data['self'] ?? null),
            customer: isset($data['customer']) ? Link::fromArray($data['customer']) : null,
            send: isset($data['send']) ? Link::fromArray($data['send']) : null,
            copy: isset($data['copy']) ? Link::fromArray($data['copy']) : null,
            accept: isset($data['accept']) ? Link::fromArray($data['accept']) : null,
            reject: isset($data['reject']) ? Link::fromArray($data['reject']) : null,
            invoice: isset($data['invoice']) ? Link::fromArray($data['invoice']) : null,
            download: isset($data['download']) ? Link::fromArray($data['download']) : null,
            send_settings: Link::fromArray($data['send_settings'] ?? null),
            line_item_suggestions: isset($data['line_item_suggestions']) ? Link::fromArray($data['line_item_suggestions']) : null,
            ledger_accounts: Link::fromArray($data['ledger_accounts'] ?? null),
        );
    }
}
