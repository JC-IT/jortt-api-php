<?php

declare(strict_types=1);

namespace JCIT\jortt\endpoints;

use JCIT\jortt\Page;
use JCIT\jortt\resources\AttachmentDownload;
use JCIT\jortt\resources\Invoice;
use JCIT\jortt\resources\InvoiceDownload;
use JCIT\jortt\resources\InvoiceLedgerAccounts;
use JCIT\jortt\resources\LineItemSuggestionList;
use JCIT\jortt\resources\NextPossibleInvoiceNumber;
use JCIT\jortt\resources\PaymentMethodLedgerAccounts;
use JCIT\jortt\resources\PaymentMethodSource;
use JCIT\jortt\resources\PeppolSchemeCatalog;
use JCIT\jortt\resources\SendSettings;

/**
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 *
 * @see https://developer.jortt.nl/#tag-invoices
 *
 * @phpstan-type AttachmentInput array{
 *     id: string,
 *     name?: string|null,
 * }
 * @phpstan-type CreateAndSendInvoiceInput array{
 *     customer_id: string,
 *     invoice_date?: string,
 *     payment_term?: int,
 *     tradename_id?: string,
 *     delivery_period?: string,
 *     delivery_period_end?: string,
 *     net_amounts?: bool,
 *     introduction?: string,
 *     remarks?: string,
 *     reference?: string,
 *     purchase_reference?: string,
 *     sold_via_platform?: bool,
 *     payment_method?: 'pay_later'|'direct_debit'|'already_paid',
 *     invoice_marked_free_of_vat?: bool,
 *     label_ids?: list<string>,
 *     line_items: list<InvoiceLineItemInput>,
 *     discounts?: list<InvoiceDiscountInput>,
 *     send_method: 'self'|'email'|'peppol',
 *     attachments?: list<AttachmentInput>,
 * }
 * @phpstan-type CreditAndSendInvoiceInput array{
 *     send_method: 'self'|'email'|'peppol',
 * }
 * @phpstan-type CreditInvoiceInput array{}
 * @phpstan-type InvoiceDiscountInput array{
 *     description: string,
 *     percentage: string,
 * }
 * @phpstan-type InvoiceInput array{
 *     customer_id?: string,
 *     invoice_date?: string,
 *     payment_term?: int,
 *     tradename_id?: string,
 *     delivery_period?: string,
 *     delivery_period_end?: string,
 *     net_amounts?: bool,
 *     introduction?: string,
 *     remarks?: string,
 *     reference?: string,
 *     purchase_reference?: string,
 *     sold_via_platform?: bool,
 *     payment_method?: 'pay_later'|'direct_debit'|'already_paid',
 *     invoice_marked_free_of_vat?: bool,
 *     label_ids?: list<string>,
 *     line_items?: list<InvoiceLineItemInput>,
 *     discounts?: list<InvoiceDiscountInput>,
 * }
 * @phpstan-type InvoiceLineItemInput array{
 *     description: string,
 *     quantity: string,
 *     amount: UnitPriceInput,
 *     vat: VatInput,
 *     ledger_account_id?: string|null,
 * }
 * @phpstan-type SendInvoiceInput array{
 *     send_method: 'self'|'email'|'peppol',
 *     email_address_customer?: string,
 *     mail_subject?: string,
 *     mail_body?: string,
 *     send_copy_to_me?: bool,
 *     cc_addresses?: list<string>,
 *     peppol_scheme_code?: string,
 *     peppol_identifier?: string,
 *     attachments?: list<AttachmentInput>,
 * }
 * @phpstan-type SetLabelsInput array{
 *     label_ids: list<string>,
 * }
 * @phpstan-type UnitPriceInput array{
 *     value: string,
 *     currency: 'EUR',
 * }
 * @phpstan-type UpdateInvoiceInput array{
 *     customer_id?: string|null,
 *     tradename_id?: string|null,
 *     invoice_date?: string|null,
 *     payment_term?: int|null,
 *     delivery_period?: string|null,
 *     delivery_period_end?: string|null,
 *     introduction?: string|null,
 *     remarks?: string|null,
 *     reference?: string|null,
 *     purchase_reference?: string|null,
 *     payment_method?: 'pay_later'|'direct_debit'|'already_paid'|null,
 *     net_amounts?: bool|null,
 *     invoice_marked_free_of_vat?: bool|null,
 *     line_items?: list<InvoiceLineItemInput>,
 *     discounts?: list<InvoiceDiscountInput>,
 * }
 * @phpstan-type VatInput array{
 *     value: string,
 *     category?: 'exempt'|'margin_goods_high'|'travel_services_high'|null,
 * }
 */
class InvoicesEndpoint extends BaseEndpoint
{
    /**
     * Copy an invoice.
     *
     * Creates a draft with the customer, lines and texts of a sent invoice, and answers 201 with
     * that draft, as `GET /v5/invoices/{id}` does. Fails with 422 `operation.invalid`, detail
     * `not_sent`, while the invoice is still a draft.
     *
     * Required scope: `invoicing:write`
     *
     * @param string $id Identifier of the invoice to copy.
     */
    public function copy(string $id): Invoice
    {
        return $this->requestResource(
            Invoice::class,
            'POST',
            $this->path('/v5/invoices/{id}/copy', ['id' => $id]),
        );
    }

    /**
     * Create an invoice.
     *
     * Creates a draft invoice with invoice-level VAT: the VAT is computed over the totals per
     * percentage, after discounts. Send it with `POST /v5/invoices/{id}/send`, or create and send
     * in one call with `POST /v5/invoices/send`. Periodic invoices cannot be created through this
     * API.
     *
     * A minimal draft for a customer, one line of 2 hours at €50.00 excl. 21% VAT:
     * `{"customer_id": "…", "line_items": [{"description": "Consultancy", "quantity": "2",
     * "amount": {"value": "50.00", "currency": "EUR"}, "vat": {"value": "0.21"}}]}`, which
     * totals `100.00` excl. and `121.00` incl. VAT.
     *
     * Answers 201 with the whole invoice, as `GET /v5/invoices/{id}` does. Fails with 422
     * `params.invalid` on a customer, label or tradename the organization does not have
     * (`is_invalid`), and with 422 when the domain refuses the invoice: a line's VAT percentage
     * the invoice may not carry, a ledger account outside `GET /v5/invoices/ledger_accounts`, a
     * `delivery_period_end` that is not after `delivery_period`.
     *
     * Required scope: `invoicing:write`
     *
     * @param array<string, mixed> $data
     * @phpstan-param InvoiceInput $data
     */
    public function create(array $data = []): Invoice
    {
        return $this->requestResource(
            Invoice::class,
            'POST',
            '/v5/invoices',
            body: $data,
        );
    }

    /**
     * Create and send an invoice.
     *
     * Creates an invoice as `POST /v5/invoices` does and sends it right after, so it must have a
     * customer and at least one line. Sending needs `invoicing:admin`.
     *
     * Answers 201 with the whole invoice, as `GET /v5/invoices/{id}` does. It is still `draft`
     * in that answer; the send runs in the background, so poll the invoice until its
     * `invoice_status` is `sent`. Fails with 422 as `POST /v5/invoices` does, and then nothing is
     * created.
     *
     * Required scope: `invoicing:admin`
     *
     * @param array<string, mixed> $data
     * @phpstan-param CreateAndSendInvoiceInput $data
     */
    public function createAndSend(array $data): Invoice
    {
        return $this->requestResource(
            Invoice::class,
            'POST',
            '/v5/invoices/send',
            body: $data,
        );
    }

    /**
     * Credit an invoice.
     *
     * Creates a draft credit invoice that reverses every line of the invoice, so its totals are
     * the negatives of the original's: crediting `121.00` incl. VAT gives `-121.00`. It is dated
     * today with the organization's payment term, and answers 201 with the credit invoice, as
     * `GET /v5/invoices/{id}` does. Send it with `POST /v5/invoices/{id}/send`, or credit and
     * send in one call with `POST /v5/invoices/{id}/credit/send`; a `send_method` here is refused
     * as an unknown field. Fails with 422 while the invoice is still a draft.
     *
     * Required scope: `invoicing:write`
     *
     * @param string $id Identifier of the invoice to credit.
     * @param array<string, mixed> $data
     * @phpstan-param CreditInvoiceInput $data
     */
    public function credit(string $id, array $data = []): Invoice
    {
        return $this->requestResource(
            Invoice::class,
            'POST',
            $this->path('/v5/invoices/{id}/credit', ['id' => $id]),
            body: $data,
        );
    }

    /**
     * Credit an invoice and send the credit invoice.
     *
     * Creates a credit invoice as `POST /v5/invoices/{id}/credit` does and sends it right after.
     * Sending needs `invoicing:admin`. The credit invoice is still `draft` in the answer, and is
     * sent in the background. Fails with 422 while the invoice is still a draft, and with 422
     * `no_customer` for an invoice without a customer.
     *
     * Required scope: `invoicing:admin`
     *
     * @param string $id Identifier of the invoice to credit.
     * @param array<string, mixed> $data
     * @phpstan-param CreditAndSendInvoiceInput $data
     */
    public function creditAndSend(string $id, array $data): Invoice
    {
        return $this->requestResource(
            Invoice::class,
            'POST',
            $this->path('/v5/invoices/{id}/credit/send', ['id' => $id]),
            body: $data,
        );
    }

    /**
     * Delete a draft invoice.
     *
     * Deletes the invoice. Only a draft can be deleted; a sent invoice is credited instead, and deleting
     * one is refused with 422 `operation.invalid`, detail `cannot_delete_invoice_with_invoice_number`.
     *
     * Required scope: `invoicing:write`
     *
     * @param string $id Identifier of the invoice.
     */
    public function delete(string $id): void
    {
        $this->client->request(
            'DELETE',
            $this->path('/v5/invoices/{id}', ['id' => $id]),
        );
    }

    /**
     * Download the invoice PDF.
     *
     * A URL the invoice PDF can be downloaded from, valid for 10 minutes. Fails with 422
     * while the invoice has no PDF yet; the PDF is rendered when the invoice is sent.
     *
     * Required scope: `invoicing:read`
     *
     * @param string $id Identifier of the invoice.
     */
    public function download(string $id): InvoiceDownload
    {
        return $this->requestResource(
            InvoiceDownload::class,
            'GET',
            $this->path('/v5/invoices/{id}/download', ['id' => $id]),
        );
    }

    /**
     * Download an attachment of the invoice.
     *
     * A URL a file sent along with the invoice can be downloaded from, valid for 10 minutes,
     * with the name and media type it downloads as. Follow `_links.download` of an entry in
     * the `attachments` of the invoice rather than building the path.
     *
     * Required scope: `invoicing:read`
     *
     * @param string $id Identifier of the invoice.
     * @param string $attachmentId Identifier of the attachment, the `id` of an entry in `attachments`.
     */
    public function downloadAttachment(string $id, string $attachmentId): AttachmentDownload
    {
        return $this->requestResource(
            AttachmentDownload::class,
            'GET',
            $this->path('/v5/invoices/{id}/attachments/{attachment_id}/download', ['id' => $id, 'attachment_id' => $attachmentId]),
        );
    }

    /**
     * Get an invoice.
     *
     * Required scope: `invoicing:read`
     *
     * @param string $id Identifier of the invoice.
     */
    public function get(string $id): Invoice
    {
        return $this->requestResource(
            Invoice::class,
            'GET',
            $this->path('/v5/invoices/{id}', ['id' => $id]),
        );
    }

    /**
     * Suggest lines for an invoice.
     *
     * Searches your articles and recently invoiced lines for lines matching the query,
     * with their VAT percentage adjusted to what this invoice may carry. The invoice must
     * have a customer, since the valid percentages depend on who is invoiced.
     *
     * Required scope: `invoicing:write`
     *
     * @param string $id Identifier of the invoice.
     * @param string $query Text to search the articles and invoiced lines for.
     */
    public function getLineItemSuggestions(string $id, string $query): LineItemSuggestionList
    {
        return $this->requestResource(
            LineItemSuggestionList::class,
            'GET',
            $this->path('/v5/invoices/{id}/line_item_suggestions', ['id' => $id]),
            query: [
                'query' => $query,
            ],
        );
    }

    /**
     * Preview the next invoice number.
     *
     * The number the invoice would get if it were sent now, following your numbering
     * settings for its invoice date, or for today while it has none. The definitive number
     * is assigned when the invoice is sent; if another invoice is sent first, that one takes
     * this number.
     *
     * Required scope: `invoicing:write`
     *
     * @param string $id Identifier of the invoice.
     */
    public function getNextPossibleNumber(string $id): NextPossibleInvoiceNumber
    {
        return $this->requestResource(
            NextPossibleInvoiceNumber::class,
            'GET',
            $this->path('/v5/invoices/{id}/next_possible_invoice_number', ['id' => $id]),
        );
    }

    /**
     * List Peppol identifier schemes.
     *
     * The schemes a Peppol participant identifier can use, per country. The catalog changes with
     * releases of jortt, not with your data.
     *
     * Required scope: `invoicing:read`
     */
    public function getPeppolSchemeCatalog(): PeppolSchemeCatalog
    {
        return $this->requestResource(
            PeppolSchemeCatalog::class,
            'GET',
            '/v5/invoices/peppol_scheme_catalog',
        );
    }

    /**
     * Get the send settings of an invoice.
     *
     * What sending this invoice by email will use unless the send call overrides it: the
     * subject and body resolved from your email template, and the files it sends along.
     *
     * Required scope: `invoicing:admin`
     *
     * @param string $id Identifier of the invoice.
     */
    public function getSendSettings(string $id): SendSettings
    {
        return $this->requestResource(
            SendSettings::class,
            'GET',
            $this->path('/v5/invoices/{id}/send_settings', ['id' => $id]),
        );
    }

    /**
     * List invoices.
     *
     * The invoices of the organization, the most recently created first.
     *
     * Required scope: `invoicing:read`
     *
     * @param string|null $query Text to search for in the invoice number, the customer and the lines.
     * @param 'sent'|'draft'|'unpaid'|'late'|'paid'|null $invoiceStatus Only invoices in this status. `unpaid`, `late` and `paid` select sent invoices by their payment state.
     * @param int|null $page Page to return, starting at 1.
     * @return Page<Invoice>
     */
    public function list(?string $query = null, ?string $invoiceStatus = null, ?int $page = null): Page
    {
        return $this->requestPage(
            Invoice::class,
            '/v5/invoices',
            query: [
                'query' => $query,
                'invoice_status' => $invoiceStatus,
                'page' => $page,
            ],
        );
    }

    /**
     * List the ledger accounts for invoice lines.
     *
     * The ledger accounts the lines of an invoice or estimate can be booked on, the ones to
     * choose a line's `ledger_account_id` from, and the customer's `default_ledger_account_id`.
     * Only the accounts marked `selectable` take a booking. `default_ledger_account_id` is
     * where a line goes that names no account, for a customer without a default of its own.
     *
     * Required scope: `invoicing:read` or `bookkeeping:read` or `hours_and_projects:read`
     */
    public function listLedgerAccounts(): InvoiceLedgerAccounts
    {
        return $this->requestResource(
            InvoiceLedgerAccounts::class,
            'GET',
            '/v5/invoices/ledger_accounts',
        );
    }

    /**
     * List the ledger accounts an invoice can be paid from.
     *
     * The ledger accounts a payment of the invoice can be registered on. Empty while the invoice
     * is a draft.
     *
     * Required scope: `invoicing:read`
     *
     * @param string $id Identifier of the invoice.
     */
    public function listPaymentMethodLedgerAccounts(string $id): PaymentMethodLedgerAccounts
    {
        return $this->requestResource(
            PaymentMethodLedgerAccounts::class,
            'GET',
            $this->path('/v5/invoices/{id}/payment_methods/ledger_accounts', ['id' => $id]),
        );
    }

    /**
     * List the entities that can settle an invoice.
     *
     * The entities whose open amount can settle the invoice: those that pay the other way, booked
     * within the last 24 months and outside a closed year, ordered by how closely the amount
     * matches. The number of suggestions is capped per kind of entity, so the list holds the closest
     * matches rather than everything outstanding. Settling an invoice against them is bookkeeping,
     * so the lookup needs `bookkeeping:write`.
     *
     * Required scope: `bookkeeping:write`
     *
     * @param string $id Identifier of the invoice.
     * @param int|null $page Page to return, starting at 1. Pages hold 30 entities.
     * @return Page<PaymentMethodSource>
     */
    public function listPaymentMethodSources(string $id, ?int $page = null): Page
    {
        return $this->requestPage(
            PaymentMethodSource::class,
            $this->path('/v5/invoices/{id}/payment_methods/sources', ['id' => $id]),
            query: [
                'page' => $page,
            ],
        );
    }

    /**
     * Send an invoice.
     *
     * Finalizes the invoice, assigning its number and due date, and sends it by the chosen method.
     * Email and Peppol details that are not given are taken from your email template and from the
     * customer. A sent invoice can be mailed again,
     * and one whose Peppol delivery failed can be sent through Peppol again; its number stays.
     * Fails with 422 when a sent invoice is sent by `self` again, when it was already delivered
     * through Peppol or still is being, when a draft still lacks a customer or lines, or when
     * what the method needs is missing: a finance email address, a Peppol identifier on the
     * customer, Peppol access of the organization.
     *
     * Required scope: `invoicing:admin`
     *
     * @param string $id Identifier of the invoice.
     * @param array<string, mixed> $data
     * @phpstan-param SendInvoiceInput $data
     */
    public function send(string $id, array $data): Invoice
    {
        return $this->requestResource(
            Invoice::class,
            'POST',
            $this->path('/v5/invoices/{id}/send', ['id' => $id]),
            body: $data,
        );
    }

    /**
     * Replace the labels of an invoice.
     *
     * Replaces the labels of the invoice, a draft or a sent one, with the given set, and answers
     * the invoice. The labels of the customer are not added: what is sent is what the invoice
     * ends up with. The labels to choose from are listed by `GET /v5/labels`.
     *
     * Required scope: `invoicing:write`
     *
     * @param string $id Identifier of the invoice.
     * @param array<string, mixed> $data
     * @phpstan-param SetLabelsInput $data
     */
    public function setLabels(string $id, array $data): Invoice
    {
        return $this->requestResource(
            Invoice::class,
            'PUT',
            $this->path('/v5/invoices/{id}/labels', ['id' => $id]),
            body: $data,
        );
    }

    /**
     * Replace a draft invoice.
     *
     * Replaces a draft invoice with the state sent: a field left out is cleared or set to the
     * default a create gives, as the body describes, so send the values `GET` answered with your
     * changes in them. What is sent back unchanged is not checked again. The labels are not part
     * of it; replace those with `PUT /v5/invoices/{id}/labels`. Fails with 422 `operation.invalid`,
     * detail `already_sent`, once the invoice is sent: a sent invoice is credited, not changed.
     * Fails with 422 `params.invalid` with `is_missing` when it would take away the date, the
     * delivery period or every line of the draft, and with 422 when the domain refuses what
     * changes, as on creating an invoice.
     *
     * Required scope: `invoicing:write`
     *
     * @param string $id Identifier of the invoice.
     * @param array<string, mixed> $data
     * @phpstan-param UpdateInvoiceInput $data
     */
    public function update(string $id, array $data = []): Invoice
    {
        return $this->requestResource(
            Invoice::class,
            'PUT',
            $this->path('/v5/invoices/{id}', ['id' => $id]),
            body: $data,
        );
    }
}
