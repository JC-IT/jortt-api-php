<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * An invoice. A `draft` can still change; once `sent` it is frozen, and the customer's
 * details are copied onto it as they were at that moment.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class Invoice extends BaseResource
{
    public function __construct(
        /**
         * Identifier of the invoice.
         */
        public string $id,
        /**
         * Whether the invoice is still a draft or has been sent.
         *
         * @var 'draft'|'sent'
         */
        public string $invoice_status,
        /**
         * Identifier of the customer, or null while a draft has none.
         */
        public ?string $customer_id,
        /**
         * Identifier of the tradename the invoice is sent under; null for the organization.
         */
        public ?string $tradename_id,
        /**
         * Number assigned when the invoice was sent, or null while it is a draft.
         */
        public ?string $invoice_number,
        /**
         * Date of the invoice; determines the VAT period.
         */
        public ?string $invoice_date,
        /**
         * Date payment is due.
         */
        public ?string $invoice_due_date,
        /**
         * Date the invoice was sent, or null while it is a draft.
         */
        public ?string $invoice_date_sent,
        /**
         * Whether the line amounts include VAT.
         */
        public ?bool $net_amounts,
        /**
         * Whether the invoice is marked as carrying no VAT.
         */
        public ?bool $invoice_marked_free_of_vat,
        /**
         * Identifier of the invoice this one credits, or null.
         */
        public ?string $credited_invoice_id,
        /**
         * Text printed below the lines.
         */
        public ?string $remarks,
        /**
         * Text printed above the lines.
         */
        public ?string $introduction,
        /**
         * Number of reminders sent to the customer.
         */
        public ?int $number_of_reminders_sent,
        /**
         * Date of the last reminder, or null when none was sent.
         */
        public ?string $last_reminded_at,
        /**
         * Language the invoice is rendered in.
         */
        public ?string $language,
        /**
         * Status of the Peppol delivery, or null when it was not sent through Peppol.
         */
        public ?string $peppol_status,
        /**
         * Purchase order reference of the customer printed on the invoice.
         */
        public ?string $purchase_reference,
        /**
         * Reference printed on the invoice.
         */
        public ?string $reference,
        /**
         * First day of the period the invoice is revenue of, or null while a draft has none; sending sets it to the
         * month of the invoice date.
         */
        public ?string $delivery_period,
        /**
         * First day of the last month of the revenue period, or null when the period is one month.
         */
        public ?string $delivery_period_end,
        /**
         * Days between `invoice_date` and `invoice_due_date`, or null while the invoice has no date.
         */
        public ?int $payment_term,
        /**
         * Total excluding VAT, positive for a sale. Negative for a credit invoice: crediting `100.00` gives `-100.00`.
         */
        public ?Amount $invoice_total,
        /**
         * Total including VAT, positive for a sale. Negative for a credit invoice: crediting `121.00` gives `-121.00`.
         */
        public ?Amount $invoice_total_incl_vat,
        /**
         * Amount still to be paid, including VAT, positive while the customer owes it. Negative for a credit invoice
         * whose amount is still to be paid back.
         */
        public Amount $invoice_due_amount,
        /**
         * How the invoice was sent, or null while it is a draft. `jortt` is no longer offered.
         *
         * @var 'self'|'email'|'peppol'|'jortt'|null
         */
        public ?string $send_method,
        /**
         * How the invoice is to be paid; determines the payment instructions printed on it.
         *
         * @var 'pay_later'|'direct_debit'|'already_paid'|null
         */
        public ?string $payment_method,
        /**
         * Company name of the customer.
         */
        public ?string $customer_company_name,
        /**
         * Person the invoice is addressed to.
         */
        public ?string $customer_attn,
        /**
         * Street of the customer.
         */
        public ?string $customer_address_street,
        /**
         * City of the customer.
         */
        public ?string $customer_address_city,
        /**
         * Postal code of the customer.
         */
        public ?string $customer_address_postal_code,
        /**
         * ISO 3166-1 alpha-2 country code of the customer.
         */
        public ?string $customer_address_country_code,
        /**
         * Country of the customer, as printed.
         */
        public ?string $customer_address_country_name,
        /**
         * Extra address line of the customer.
         */
        public ?string $customer_address_extra_information,
        /**
         * Whether VAT is shifted to the customer.
         */
        public ?bool $customer_vat_shifted,
        /**
         * VAT number of the customer.
         */
        public ?string $customer_vat_number,
        /**
         * Whether the customer is in the EU, as of sending.
         */
        public ?bool $customer_in_eu,
        /**
         * Reference of the customer.
         */
        public ?string $customer_reference,
        /**
         * Whether the customer is a private person.
         */
        public ?bool $customer_is_private,
        /**
         * Address the invoice was mailed to.
         */
        public ?string $customer_mail_to,
        /**
         * Addresses the invoice was mailed to in cc.
         *
         * @var list<string>|null|null
         */
        public ?array $customer_mail_cc_addresses,
        /**
         * The lines of the invoice.
         *
         * @var list<InvoiceLineItem>
         */
        public array $line_items,
        /**
         * Discounts over the invoice.
         *
         * @var list<InvoiceDiscount>
         */
        public array $discounts,
        /**
         * Files sent along with the invoice.
         *
         * @var list<Attachment>
         */
        public array $attachments,
        /**
         * Identifiers of the invoices crediting this one.
         *
         * @var list<string>
         */
        public array $credit_invoice_ids,
        /**
         * Identifiers of the labels on the invoice, which `PUT /v5/invoices/{id}/labels` replaces.
         *
         * @var list<string>
         */
        public array $label_ids,
        /**
         * Actions the invoice allows in its current state. `send` and `resend` are served by `POST
         * /v5/invoices/{id}/send`, `clone` by `/copy`, `credit` by `/credit` and `download` by `GET /download`; the
         * others, such as `send_reminder`, have no endpoint in this API yet.
         *
         * @var list<string>
         */
        public array $possible_actions,
        /**
         * When the invoice was created.
         */
        public string $created_at,
        /**
         * Where to act on the invoice.
         */
        public InvoiceLinks $_links,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            id: $data['id'] ?? null,
            invoice_status: $data['invoice_status'] ?? null,
            customer_id: $data['customer_id'] ?? null,
            tradename_id: $data['tradename_id'] ?? null,
            invoice_number: $data['invoice_number'] ?? null,
            invoice_date: $data['invoice_date'] ?? null,
            invoice_due_date: $data['invoice_due_date'] ?? null,
            invoice_date_sent: $data['invoice_date_sent'] ?? null,
            net_amounts: $data['net_amounts'] ?? null,
            invoice_marked_free_of_vat: $data['invoice_marked_free_of_vat'] ?? null,
            credited_invoice_id: $data['credited_invoice_id'] ?? null,
            remarks: $data['remarks'] ?? null,
            introduction: $data['introduction'] ?? null,
            number_of_reminders_sent: $data['number_of_reminders_sent'] ?? null,
            last_reminded_at: $data['last_reminded_at'] ?? null,
            language: $data['language'] ?? null,
            peppol_status: $data['peppol_status'] ?? null,
            purchase_reference: $data['purchase_reference'] ?? null,
            reference: $data['reference'] ?? null,
            delivery_period: $data['delivery_period'] ?? null,
            delivery_period_end: $data['delivery_period_end'] ?? null,
            payment_term: $data['payment_term'] ?? null,
            invoice_total: isset($data['invoice_total']) ? Amount::fromArray($data['invoice_total']) : null,
            invoice_total_incl_vat: isset($data['invoice_total_incl_vat']) ? Amount::fromArray($data['invoice_total_incl_vat']) : null,
            invoice_due_amount: Amount::fromArray($data['invoice_due_amount'] ?? null),
            send_method: $data['send_method'] ?? null,
            payment_method: $data['payment_method'] ?? null,
            customer_company_name: $data['customer_company_name'] ?? null,
            customer_attn: $data['customer_attn'] ?? null,
            customer_address_street: $data['customer_address_street'] ?? null,
            customer_address_city: $data['customer_address_city'] ?? null,
            customer_address_postal_code: $data['customer_address_postal_code'] ?? null,
            customer_address_country_code: $data['customer_address_country_code'] ?? null,
            customer_address_country_name: $data['customer_address_country_name'] ?? null,
            customer_address_extra_information: $data['customer_address_extra_information'] ?? null,
            customer_vat_shifted: $data['customer_vat_shifted'] ?? null,
            customer_vat_number: $data['customer_vat_number'] ?? null,
            customer_in_eu: $data['customer_in_eu'] ?? null,
            customer_reference: $data['customer_reference'] ?? null,
            customer_is_private: $data['customer_is_private'] ?? null,
            customer_mail_to: $data['customer_mail_to'] ?? null,
            customer_mail_cc_addresses: $data['customer_mail_cc_addresses'] ?? null,
            line_items: InvoiceLineItem::fromList($data['line_items'] ?? null),
            discounts: InvoiceDiscount::fromList($data['discounts'] ?? null),
            attachments: Attachment::fromList($data['attachments'] ?? null),
            credit_invoice_ids: $data['credit_invoice_ids'] ?? null,
            label_ids: $data['label_ids'] ?? null,
            possible_actions: $data['possible_actions'] ?? null,
            created_at: $data['created_at'] ?? null,
            _links: InvoiceLinks::fromArray($data['_links'] ?? null),
        );
    }
}
