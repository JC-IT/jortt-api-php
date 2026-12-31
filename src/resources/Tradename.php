<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * A name the organization trades under, with the details an invoice or estimate sent under it
 * shows. The organization itself is one, with its own details, next to the tradenames it
 * added.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class Tradename extends BaseResource
{
    public function __construct(
        /**
         * Identifier of the tradename, the value the `tradename_id` of a customer, invoice or estimate takes.
         */
        public string $id,
        /**
         * Name of the company as invoices show it.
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
         * City.
         */
        public ?string $address_city,
        /**
         * Postal code.
         */
        public ?string $address_postal_code,
        /**
         * Country of the address, as an ISO 3166-1 alpha-2 code such as `NL`.
         */
        public ?string $address_country_code,
        /**
         * Phone number.
         */
        public ?string $phonenumber,
        /**
         * Name the bank account is held in.
         */
        public ?string $bank_account_in_the_name_of,
        /**
         * IBAN of the bank account payments are asked to.
         */
        public ?string $iban,
        /**
         * BIC of that bank account.
         */
        public ?string $bic,
        /**
         * Email address invoices are sent from.
         */
        public ?string $finance_email,
        /**
         * Website, as invoices show it.
         */
        public ?string $website,
        /**
         * `organization` for the organization itself, whose details are the organization's own and change with them;
         * `tradename` for a tradename the organization added.
         *
         * @var 'organization'|'tradename'
         */
        public string $tradename_type,
        /**
         * Whether the owner of `finance_email` confirmed it, by the link in the email sent to that address. Invoices
         * and estimates cannot be sent under a tradename until it is. Always true for the organization itself.
         */
        public bool $confirmed,
        /**
         * The Mollie website profile online payments of invoices sent under the tradename go to: the one linked to the
         * tradename, or else the one of the organization itself. Null when none is linked, or the organization has no
         * Mollie account connected.
         */
        public ?MollieProfile $mollie_profile,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            id: $data['id'] ?? null,
            company_name: $data['company_name'] ?? null,
            company_name_line_2: $data['company_name_line_2'] ?? null,
            address_street: $data['address_street'] ?? null,
            address_city: $data['address_city'] ?? null,
            address_postal_code: $data['address_postal_code'] ?? null,
            address_country_code: $data['address_country_code'] ?? null,
            phonenumber: $data['phonenumber'] ?? null,
            bank_account_in_the_name_of: $data['bank_account_in_the_name_of'] ?? null,
            iban: $data['iban'] ?? null,
            bic: $data['bic'] ?? null,
            finance_email: $data['finance_email'] ?? null,
            website: $data['website'] ?? null,
            tradename_type: $data['tradename_type'] ?? null,
            confirmed: $data['confirmed'] ?? null,
            mollie_profile: isset($data['mollie_profile']) ? MollieProfile::fromArray($data['mollie_profile']) : null,
        );
    }
}
