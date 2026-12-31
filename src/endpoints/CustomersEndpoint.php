<?php

declare(strict_types=1);

namespace JCIT\jortt\endpoints;

use JCIT\jortt\Page;
use JCIT\jortt\resources\Customer;
use JCIT\jortt\resources\CustomerTotals;
use JCIT\jortt\resources\CustomerVatPercentages;

/**
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 *
 * @see https://developer.jortt.nl/#tag-customers
 *
 * @phpstan-type CustomerInput array{
 *     customer_name: string,
 *     is_private: bool,
 *     address_street?: string,
 *     address_postal_code?: string,
 *     address_city?: string,
 *     address_country_code?: string,
 *     address_extra_information?: string,
 *     attn?: string,
 *     email?: string,
 *     cc_emails?: list<string>,
 *     shift_vat?: bool,
 *     vat_number?: string,
 *     coc_number?: string,
 *     salutation?: 'sir'|'madam'|'family',
 *     initials?: string,
 *     first_name?: string,
 *     last_name?: string,
 *     date_of_birth?: string,
 *     citizen_service_number?: string,
 *     phonenumber?: string,
 *     website?: string,
 *     email_salutation?: string,
 *     additional_information?: string,
 *     payment_term?: int,
 *     invoice_language?: 'nl'|'de'|'en'|'fr'|'es',
 *     payment_method_invoice?: 'pay_later'|'direct_debit'|'already_paid',
 *     reference?: string,
 *     default_ledger_account_id?: string,
 *     tradename_id?: string,
 *     default_discount_description?: string,
 *     default_discount_percentage?: string,
 *     peppol_scheme_code?: string,
 *     peppol_identifier?: string,
 *     label_ids?: list<string>,
 * }
 * @phpstan-type SetArchivedInput array{
 *     archived: bool,
 * }
 * @phpstan-type UpdateCustomerInput array{
 *     customer_name: string,
 *     is_private: bool,
 *     address_street?: string|null,
 *     address_postal_code?: string|null,
 *     address_city?: string|null,
 *     address_country_code?: string,
 *     address_extra_information?: string|null,
 *     attn?: string|null,
 *     email?: string|null,
 *     cc_emails?: list<string>,
 *     shift_vat?: bool,
 *     vat_number?: string|null,
 *     coc_number?: string|null,
 *     salutation?: 'sir'|'madam'|'family'|null,
 *     initials?: string|null,
 *     first_name?: string|null,
 *     last_name?: string|null,
 *     date_of_birth?: string|null,
 *     citizen_service_number?: string|null,
 *     phonenumber?: string|null,
 *     website?: string|null,
 *     email_salutation?: string|null,
 *     additional_information?: string|null,
 *     payment_term?: int,
 *     invoice_language?: 'nl'|'de'|'en'|'fr'|'es',
 *     payment_method_invoice?: 'pay_later'|'direct_debit'|'already_paid',
 *     reference?: string|null,
 *     default_ledger_account_id?: string|null,
 *     tradename_id?: string|null,
 *     default_discount_description?: string|null,
 *     default_discount_percentage?: string|null,
 *     peppol_scheme_code?: string|null,
 *     peppol_identifier?: string|null,
 *     label_ids?: list<string>,
 * }
 */
class CustomersEndpoint extends BaseEndpoint
{
    /**
     * Create a customer.
     *
     * Creates a customer from the fields of the body; the body's description lists the defaults
     * of the fields left out and each 422 with what to change.
     *
     * Required scope: `invoicing:write`
     *
     * @param array<string, mixed> $data
     * @phpstan-param CustomerInput $data
     */
    public function create(array $data): Customer
    {
        return $this->requestResource(
            Customer::class,
            'POST',
            '/v5/customers',
            body: $data,
        );
    }

    /**
     * Archive a customer.
     *
     * Archives the customer: it disappears from the list, which shows it only with
     * `?archived=true`, and its invoices stay. The same as setting `archived` to true. Fails with 422 when the
     * customer is archived already.
     *
     * Required scope: `invoicing:write`
     *
     * @param string $id Identifier of the customer.
     */
    public function delete(string $id): void
    {
        $this->client->request(
            'DELETE',
            $this->path('/v5/customers/{id}', ['id' => $id]),
        );
    }

    /**
     * Get a customer.
     *
     * Required scope: `invoicing:read` or `bookkeeping:read` or `hours_and_projects:read`
     *
     * @param string $id Identifier of the customer.
     */
    public function get(string $id): Customer
    {
        return $this->requestResource(
            Customer::class,
            'GET',
            $this->path('/v5/customers/{id}', ['id' => $id]),
        );
    }

    /**
     * Get the invoice totals of a customer.
     *
     * What the customer has been invoiced in total, what of it is still open and what is overdue.
     *
     * Required scope: `invoicing:read` or `bookkeeping:read` or `hours_and_projects:read`
     *
     * @param string $id Identifier of the customer.
     */
    public function getTotals(string $id): CustomerTotals
    {
        return $this->requestResource(
            CustomerTotals::class,
            'GET',
            $this->path('/v5/customers/{id}/totals', ['id' => $id]),
        );
    }

    /**
     * List the VAT percentages valid for a customer.
     *
     * The VAT percentages an invoice or estimate for the customer may carry today, following the
     * VAT settings of the organization and the country, kind and VAT shift of the customer.
     *
     * Required scope: `invoicing:read` or `bookkeeping:read` or `hours_and_projects:read`
     *
     * @param string $id Identifier of the customer.
     */
    public function getVatPercentages(string $id): CustomerVatPercentages
    {
        return $this->requestResource(
            CustomerVatPercentages::class,
            'GET',
            $this->path('/v5/customers/{id}/vat_percentages', ['id' => $id]),
        );
    }

    /**
     * List customers.
     *
     * The customers of the organization by name, the archived ones left out unless asked for.
     *
     * Required scope: `invoicing:read` or `bookkeeping:read` or `hours_and_projects:read`
     *
     * @param string|null $query Text to search for in the name, address, email, reference and notes of the customers.
     * @param bool|null $archived List the archived customers instead of the active ones.
     * @param 'mollie_direct_debit_requested'|'mollie_first_payment_sent'|'mollie_direct_debit_accepted'|'mollie_direct_debit_invalid'|'none'|null $mollieDirectDebitStatus Only the customers whose direct debit mandate stands at this status, as in `mollie_direct_debit_status`; `none` for the customers for whom no mandate was requested.
     * @param int|null $page Page to return, starting at 1.
     * @return Page<Customer>
     */
    public function list(
        ?string $query = null,
        ?bool $archived = null,
        ?string $mollieDirectDebitStatus = null,
        ?int $page = null,
    ): Page {
        return $this->requestPage(
            Customer::class,
            '/v5/customers',
            query: [
                'query' => $query,
                'archived' => $archived,
                'mollie_direct_debit_status' => $mollieDirectDebitStatus,
                'page' => $page,
            ],
        );
    }

    /**
     * Request a direct debit mandate from a customer.
     *
     * Mails the customer a request for an authorization payment of a few cents through Mollie.
     * Once the customer pays it, invoices for the customer can be collected by direct debit:
     * its `mollie_direct_debit_status` becomes `mollie_direct_debit_accepted` and it gets a
     * `mollie_mandate_id`. `_links.direct_debit_mandate` of the customer is null when the request
     * would be refused for a reason known without asking Mollie. Fails with 422
     * `must_have_email_address_for_direct_debit` when the customer has no `email` (set one with `PUT`),
     * `not_enabled` when the organization has no Mollie connection or its Mollie
     * account offers no payment method for direct debit, `missing_payment_method` when
     * the Mollie account offers no payment method at all, and `requires_plus_plan`
     * when the plan of the organization does not include direct debit.
     *
     * Required scope: `invoicing:read`
     *
     * @param string $id Identifier of the customer.
     */
    public function requestDirectDebitMandate(string $id): Customer
    {
        return $this->requestResource(
            Customer::class,
            'POST',
            $this->path('/v5/customers/{id}/direct_debit_mandate', ['id' => $id]),
        );
    }

    /**
     * Archive or restore a customer.
     *
     * Archives the customer, or restores an archived one. Archiving one that is archived already
     * fails with 422; restoring one that is not archived does nothing.
     *
     * Required scope: `invoicing:write`
     *
     * @param string $id Identifier of the customer.
     * @param array<string, mixed> $data
     * @phpstan-param SetArchivedInput $data
     */
    public function setArchived(string $id, array $data): Customer
    {
        return $this->requestResource(
            Customer::class,
            'PUT',
            $this->path('/v5/customers/{id}/archived', ['id' => $id]),
            body: $data,
        );
    }

    /**
     * Replace a customer.
     *
     * Replaces the customer with the body: a field left out is cleared or takes the default
     * creating gives it, labels and tradename included, and the fields creating requires are
     * required here too. Null or left out clears a field that takes null. To change one field,
     * `GET` the customer and send back the fields the body declares with that one changed: the
     * body refuses a field it does not declare, such as `id` or `archived`, with `is_unknown`.
     * Whether the customer is archived, and its direct debit mandate, stay as they are:
     * `PUT /{id}/archived` and `POST /{id}/direct_debit_mandate` change those. Fails with 422 as
     * creating does.
     *
     * Required scope: `invoicing:write`
     *
     * @param string $id Identifier of the customer.
     * @param array<string, mixed> $data
     * @phpstan-param UpdateCustomerInput $data
     */
    public function update(string $id, array $data): Customer
    {
        return $this->requestResource(
            Customer::class,
            'PUT',
            $this->path('/v5/customers/{id}', ['id' => $id]),
            body: $data,
        );
    }
}
