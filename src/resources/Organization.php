<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The organization the request acts on: the company registered in jortt, with its address,
 * registration numbers, VAT settings and plan. Everything else this API serves belongs to it.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class Organization extends BaseResource
{
    public function __construct(
        /**
         * Identifier of the organization.
         */
        public string $id,
        /**
         * Legal name of the company.
         */
        public ?string $company_name,
        /**
         * Second line of the company name, if any.
         */
        public ?string $company_name_line_2,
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
         * Country of the address, as an ISO 3166-1 alpha-2 code such as `NL`.
         */
        public ?string $address_country_code,
        /**
         * Country of the address, by name.
         */
        public ?string $address_country_name,
        /**
         * VAT identification number (btw-nummer), such as `NL123456789B01`.
         */
        public ?string $tax_registration_number,
        /**
         * Chamber of Commerce (KvK) registration number.
         */
        public ?string $chamber_of_commerce_number,
        /**
         * IBAN of the business bank account.
         */
        public ?string $bank_account_iban,
        /**
         * Domestic account number of the business bank account, for an account without an IBAN.
         */
        public ?string $bank_account_bban,
        /**
         * BIC (SWIFT code) of the bank of the business bank account.
         */
        public ?string $bank_account_bic,
        /**
         * Name of the holder of the business bank account, as invoices show it for payment.
         */
        public ?string $bank_account_holder_name,
        /**
         * Legal form of the company.
         */
        public ?string $legal_form,
        /**
         * Whether the company employs staff. Null while the organization has not answered.
         */
        public ?bool $has_staff,
        /**
         * Whether the company has one or more company cars. Null while the organization has not answered.
         */
        public ?bool $has_company_car,
        /**
         * Website of the company.
         */
        public ?string $website,
        /**
         * Phone number of the company.
         */
        public ?string $phonenumber,
        /**
         * Email address invoices and estimates are sent from.
         */
        public ?string $invoice_from_email,
        /**
         * Whether `invoice_from_email` has been confirmed. Until it is, email is sent from a jortt address.
         */
        public bool $invoice_from_email_confirmed,
        /**
         * Whether the company details an invoice needs, such as name and address, are filled in. Sending an invoice or
         * estimate is refused while this is false.
         */
        public bool $data_complete_for_sending_invoices,
        /**
         * How the organization deals with VAT. `vat`: it charges VAT. `sometimes_vat`: some of its work is exempt from
         * VAT. `never_vat`: it is exempt from VAT and charges none.
         *
         * @var 'vat'|'sometimes_vat'|'never_vat'
         */
        public string $vat_type,
        /**
         * The VAT percentage a new line on an invoice or estimate starts with today, following `vat_type`.
         */
        public Vat $default_vat,
        /**
         * Whether the organization charges the VAT of the customer's EU country on sales to consumers there, under the
         * One Stop Shop scheme.
         */
        public bool $one_stop_shop_enabled,
        /**
         * Whether the organization sells second-hand goods, art, antiques or collectables under the margin scheme
         * (margeregeling), charging VAT on its margin instead of on the selling price. It only applies with
         * `access_to_jortt_plus` and a `vat_type` other than `never_vat`, but is returned as stored: it can still be
         * true for a while after the plan lost Plus, and stays true after `vat_type` changed to `never_vat`.
         */
        public bool $vat_for_margin_goods_enabled,
        /**
         * Whether the organization sells travel services under the travel agency scheme (reisbureauregeling), charging
         * VAT on its margin. Applies and is returned as stored in the same way as `vat_for_margin_goods_enabled`.
         */
        public bool $vat_for_travel_services_enabled,
        /**
         * The VAT tax number (omzetbelastingnummer) the Dutch tax authority uses for VAT returns, such as
         * `123456789B01`. It differs from `tax_registration_number` for a sole proprietorship (`eenmanszaak`), and only
         * applies to a sole proprietorship outside Belgium whose `vat_type` is not `never_vat`. It is returned as
         * stored, also when it does not apply, such as after the legal form changed; null while not filled in.
         */
        public ?string $vat_tax_number,
        /**
         * Whether the organization works in Dutch healthcare. When false, `healthcare_big_registration_number`,
         * `healthcare_agb_code` and `healthcare_agb_practice_code` are null; when true, each of them may still be null
         * where it was not filled in.
         */
        public bool $healthcare_profession,
        /**
         * BIG registration number of the healthcare professional, eleven digits such as `12345678901`. It is returned
         * as entered; its format is not checked.
         */
        public ?string $healthcare_big_registration_number,
        /**
         * AGB code of the healthcare provider (AGB-zorgverlenerscode), eight digits such as `01123456`.
         */
        public ?string $healthcare_agb_code,
        /**
         * AGB code of the practice (AGB-praktijkcode), seven or eight digits such as `01123456`.
         */
        public ?string $healthcare_agb_practice_code,
        /**
         * Whether a Mollie account is connected, so invoices can be paid online and by direct debit.
         */
        public bool $has_mollie,
        /**
         * Whether the organization can send and receive invoices over the Peppol network.
         */
        public bool $has_peppol_access,
        /**
         * Whether the plan includes the features of jortt ZZP.
         */
        public bool $access_to_jortt_zzp,
        /**
         * Whether the plan includes the features of jortt MKB.
         */
        public bool $access_to_jortt_mkb,
        /**
         * Whether the plan includes the features of jortt Plus.
         */
        public bool $access_to_jortt_plus,
        /**
         * When the organization was registered in jortt.
         */
        public string $jortt_start_date,
        /**
         * The people who own the organization, newest first.
         *
         * @var list<OrganizationOwner>
         */
        public array $owners,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            id: $data['id'] ?? null,
            company_name: $data['company_name'] ?? null,
            company_name_line_2: $data['company_name_line_2'] ?? null,
            address_street: $data['address_street'] ?? null,
            address_postal_code: $data['address_postal_code'] ?? null,
            address_city: $data['address_city'] ?? null,
            address_country_code: $data['address_country_code'] ?? null,
            address_country_name: $data['address_country_name'] ?? null,
            tax_registration_number: $data['tax_registration_number'] ?? null,
            chamber_of_commerce_number: $data['chamber_of_commerce_number'] ?? null,
            bank_account_iban: $data['bank_account_iban'] ?? null,
            bank_account_bban: $data['bank_account_bban'] ?? null,
            bank_account_bic: $data['bank_account_bic'] ?? null,
            bank_account_holder_name: $data['bank_account_holder_name'] ?? null,
            legal_form: $data['legal_form'] ?? null,
            has_staff: $data['has_staff'] ?? null,
            has_company_car: $data['has_company_car'] ?? null,
            website: $data['website'] ?? null,
            phonenumber: $data['phonenumber'] ?? null,
            invoice_from_email: $data['invoice_from_email'] ?? null,
            invoice_from_email_confirmed: $data['invoice_from_email_confirmed'] ?? null,
            data_complete_for_sending_invoices: $data['data_complete_for_sending_invoices'] ?? null,
            vat_type: $data['vat_type'] ?? null,
            default_vat: Vat::fromArray($data['default_vat'] ?? null),
            one_stop_shop_enabled: $data['one_stop_shop_enabled'] ?? null,
            vat_for_margin_goods_enabled: $data['vat_for_margin_goods_enabled'] ?? null,
            vat_for_travel_services_enabled: $data['vat_for_travel_services_enabled'] ?? null,
            vat_tax_number: $data['vat_tax_number'] ?? null,
            healthcare_profession: $data['healthcare_profession'] ?? null,
            healthcare_big_registration_number: $data['healthcare_big_registration_number'] ?? null,
            healthcare_agb_code: $data['healthcare_agb_code'] ?? null,
            healthcare_agb_practice_code: $data['healthcare_agb_practice_code'] ?? null,
            has_mollie: $data['has_mollie'] ?? null,
            has_peppol_access: $data['has_peppol_access'] ?? null,
            access_to_jortt_zzp: $data['access_to_jortt_zzp'] ?? null,
            access_to_jortt_mkb: $data['access_to_jortt_mkb'] ?? null,
            access_to_jortt_plus: $data['access_to_jortt_plus'] ?? null,
            jortt_start_date: $data['jortt_start_date'] ?? null,
            owners: OrganizationOwner::fromList($data['owners'] ?? null),
        );
    }
}
