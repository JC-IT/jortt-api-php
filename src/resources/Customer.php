<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * A customer: a company, or a private person when `is_private`. The address of a company
 * is required; the personal attributes only apply to a private person.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class Customer extends BaseResource
{
    public function __construct(
        /**
         * Identifier of the customer.
         */
        public string $id,
        /**
         * Whether the customer is a private person rather than a company.
         */
        public bool $is_private,
        /**
         * Company name, or the full name of a private person.
         */
        public string $customer_name,
        /**
         * Street and house number.
         */
        public ?string $address_street,
        /**
         * Postal code.
         */
        public ?string $address_postal_code,
        /**
         * City.
         */
        public ?string $address_city,
        /**
         * ISO 3166-1 alpha-2 country code.
         */
        public string $address_country_code,
        /**
         * Name of the country, as printed on an invoice.
         */
        public string $address_country_name,
        /**
         * Extra address line.
         */
        public ?string $address_extra_information,
        /**
         * Person an invoice is addressed to.
         */
        public ?string $attn,
        /**
         * Address invoices and estimates are mailed to.
         */
        public ?string $email,
        /**
         * Addresses mailed in cc.
         *
         * @var list<string>
         */
        public array $cc_emails,
        /**
         * Whether VAT is shifted to the customer. Only applies to a company.
         */
        public bool $shift_vat,
        /**
         * VAT number of a company.
         */
        public ?string $vat_number,
        /**
         * Chamber of Commerce number of a company.
         */
        public ?string $coc_number,
        /**
         * How a private person is addressed.
         *
         * @var 'sir'|'madam'|'family'|null
         */
        public ?string $salutation,
        /**
         * Initials of a private person.
         */
        public ?string $initials,
        /**
         * First name of a private person.
         */
        public ?string $first_name,
        /**
         * Last name of a private person.
         */
        public ?string $last_name,
        /**
         * Date of birth of a private person.
         */
        public ?string $date_of_birth,
        /**
         * Citizen service number of a private person.
         */
        public ?string $citizen_service_number,
        /**
         * Phone number.
         */
        public ?string $phonenumber,
        /**
         * Website.
         */
        public ?string $website,
        /**
         * Salutation the email template opens with.
         */
        public ?string $email_salutation,
        /**
         * Free text about the customer, not printed anywhere.
         */
        public ?string $additional_information,
        /**
         * Days after the invoice date within which payment is due; null for the organization's term.
         */
        public ?int $payment_term,
        /**
         * Language invoices and estimates are rendered in.
         *
         * @var 'nl'|'de'|'en'|'fr'|'es'|null
         */
        public ?string $invoice_language,
        /**
         * Your own reference for the customer, such as its identifier in a CRM.
         */
        public ?string $reference,
        /**
         * Where the direct debit mandate of the customer stands, or null when none was requested.
         *
         * @var 'mollie_direct_debit_requested'|'mollie_first_payment_sent'|'mollie_direct_debit_accepted'|'mollie_direct_debit_invalid'|null
         */
        public ?string $mollie_direct_debit_status,
        /**
         * Identifier of the customer at Mollie, once it has one.
         */
        public ?string $mollie_customer_id,
        /**
         * Identifier of the direct debit mandate at Mollie, once it is accepted.
         */
        public ?string $mollie_mandate_id,
        /**
         * Identifier of the tradename the customer is invoiced under; null for the organization.
         */
        public ?string $tradename_id,
        /**
         * Description of the discount every new invoice and estimate for the customer starts with.
         */
        public ?string $default_discount_description,
        /**
         * Scheme of the Peppol identifier, from the catalog.
         */
        public ?string $peppol_scheme_code,
        /**
         * Peppol identifier an invoice is delivered to.
         */
        public ?string $peppol_identifier,
        /**
         * When the customer was created.
         */
        public string $created_at,
        /**
         * When the customer was last changed.
         */
        public string $updated_at,
        /**
         * How a new invoice for the customer is to be paid.
         *
         * @var 'pay_later'|'direct_debit'|'already_paid'
         */
        public string $payment_method_invoice,
        /**
         * Ledger account a new invoice line for the customer books on, or null for the default.
         */
        public ?string $default_ledger_account_id,
        /**
         * The default discount as a fraction. 10% is `0.1`.
         */
        public ?string $default_discount_percentage,
        /**
         * Labels of the customer, copied onto every new invoice and estimate for it.
         *
         * @var list<string>
         */
        public array $label_ids,
        /**
         * Whether the customer is archived.
         */
        public bool $archived,
        /**
         * Where to act on the customer.
         */
        public CustomerLinks $_links,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            id: $data['id'] ?? null,
            is_private: $data['is_private'] ?? null,
            customer_name: $data['customer_name'] ?? null,
            address_street: $data['address_street'] ?? null,
            address_postal_code: $data['address_postal_code'] ?? null,
            address_city: $data['address_city'] ?? null,
            address_country_code: $data['address_country_code'] ?? null,
            address_country_name: $data['address_country_name'] ?? null,
            address_extra_information: $data['address_extra_information'] ?? null,
            attn: $data['attn'] ?? null,
            email: $data['email'] ?? null,
            cc_emails: $data['cc_emails'] ?? null,
            shift_vat: $data['shift_vat'] ?? null,
            vat_number: $data['vat_number'] ?? null,
            coc_number: $data['coc_number'] ?? null,
            salutation: $data['salutation'] ?? null,
            initials: $data['initials'] ?? null,
            first_name: $data['first_name'] ?? null,
            last_name: $data['last_name'] ?? null,
            date_of_birth: $data['date_of_birth'] ?? null,
            citizen_service_number: $data['citizen_service_number'] ?? null,
            phonenumber: $data['phonenumber'] ?? null,
            website: $data['website'] ?? null,
            email_salutation: $data['email_salutation'] ?? null,
            additional_information: $data['additional_information'] ?? null,
            payment_term: $data['payment_term'] ?? null,
            invoice_language: $data['invoice_language'] ?? null,
            reference: $data['reference'] ?? null,
            mollie_direct_debit_status: $data['mollie_direct_debit_status'] ?? null,
            mollie_customer_id: $data['mollie_customer_id'] ?? null,
            mollie_mandate_id: $data['mollie_mandate_id'] ?? null,
            tradename_id: $data['tradename_id'] ?? null,
            default_discount_description: $data['default_discount_description'] ?? null,
            peppol_scheme_code: $data['peppol_scheme_code'] ?? null,
            peppol_identifier: $data['peppol_identifier'] ?? null,
            created_at: $data['created_at'] ?? null,
            updated_at: $data['updated_at'] ?? null,
            payment_method_invoice: $data['payment_method_invoice'] ?? null,
            default_ledger_account_id: $data['default_ledger_account_id'] ?? null,
            default_discount_percentage: $data['default_discount_percentage'] ?? null,
            label_ids: $data['label_ids'] ?? null,
            archived: $data['archived'] ?? null,
            _links: CustomerLinks::fromArray($data['_links'] ?? null),
        );
    }
}
