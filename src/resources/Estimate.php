<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * An estimate. Sending it freezes a version with its PDF, and `version` counts the times it
 * was sent. An update of a sent estimate that changes its customer, tradename, reference,
 * lines or discounts makes it a `draft` again, to be sent as the next version under the same
 * number.
 * The customer's details are read from the customer as it is now.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class Estimate extends BaseResource
{
    public function __construct(
        /**
         * Identifier of the estimate.
         */
        public string $id,
        /**
         * Where the estimate is in its life: `draft`, `sent`, `expired` past its `valid_until`, or `invoiced` once an
         * invoice was created from it.
         *
         * @var 'draft'|'sent'|'expired'|'invoiced'
         */
        public string $estimate_status,
        /**
         * How the customer responded: `accepted`, `rejected`, `signed` through the signing link, `pending` while a
         * signing request is out, or null.
         *
         * @var 'pending'|'accepted'|'rejected'|'signed'|null
         */
        public ?string $acceptance_status,
        /**
         * Identifier of the customer, or null while a draft has none.
         */
        public ?string $customer_id,
        /**
         * Tradename the estimate is sent under, or null for the organization.
         */
        public ?string $tradename_id,
        /**
         * Whether the line amounts include VAT.
         */
        public ?bool $net_amounts,
        /**
         * Text printed above the lines.
         */
        public ?string $introduction,
        /**
         * Text printed below the lines.
         */
        public ?string $remarks,
        /**
         * Reference printed on the estimate.
         */
        public ?string $reference,
        /**
         * Date the estimate was last sent or changed.
         */
        public ?string $sent_or_modified_on,
        /**
         * Number assigned when the estimate was first sent, kept by every version. For an estimate that was never sent,
         * the number it would get if it were sent today.
         */
        public string $estimate_number,
        /**
         * Number of versions sent; 0 while the estimate was never sent.
         */
        public int $version,
        /**
         * Date until which the estimate is valid. Defaults to the organization's estimate term from today.
         */
        public string $valid_until,
        /**
         * Language the estimate is rendered in.
         */
        public string $language,
        /**
         * Total excluding VAT, positive. Negative only when the deductions outweigh the other lines.
         */
        public Amount $total,
        /**
         * Total including VAT, positive. Negative only when the deductions outweigh the other lines.
         */
        public Amount $total_incl_vat,
        /**
         * Company name of the customer.
         */
        public ?string $customer_company_name,
        /**
         * Person the estimate is addressed to.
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
         * The lines of the estimate.
         *
         * @var list<EstimateLineItem>
         */
        public array $line_items,
        /**
         * Discounts over the estimate.
         *
         * @var list<EstimateDiscount>
         */
        public array $discounts,
        /**
         * Files sent along with the most recent version of the estimate.
         *
         * @var list<Attachment>
         */
        public array $attachments,
        /**
         * Actions the estimate allows in its current state, such as `edit`, `send`, `download`, `delete`, `accept`,
         * `reject`, `invoice` or `clone`; `clone` is served by `/copy`. It is a summary of the state, not a promise:
         * `send`, `accept` and `reject` are listed for a sent estimate that the endpoints refuse, and `invoice` is left
         * out for one never sent that `/invoice` accepts. Follow `_links`, which is null for every action its endpoint
         * refuses.
         *
         * @var list<string>
         */
        public array $possible_actions,
        /**
         * Where to act on the estimate.
         */
        public EstimateLinks $_links,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            id: $data['id'] ?? null,
            estimate_status: $data['estimate_status'] ?? null,
            acceptance_status: $data['acceptance_status'] ?? null,
            customer_id: $data['customer_id'] ?? null,
            tradename_id: $data['tradename_id'] ?? null,
            net_amounts: $data['net_amounts'] ?? null,
            introduction: $data['introduction'] ?? null,
            remarks: $data['remarks'] ?? null,
            reference: $data['reference'] ?? null,
            sent_or_modified_on: $data['sent_or_modified_on'] ?? null,
            estimate_number: $data['estimate_number'] ?? null,
            version: $data['version'] ?? null,
            valid_until: $data['valid_until'] ?? null,
            language: $data['language'] ?? null,
            total: Amount::fromArray($data['total'] ?? null),
            total_incl_vat: Amount::fromArray($data['total_incl_vat'] ?? null),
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
            line_items: EstimateLineItem::fromList($data['line_items'] ?? null),
            discounts: EstimateDiscount::fromList($data['discounts'] ?? null),
            attachments: Attachment::fromList($data['attachments'] ?? null),
            possible_actions: $data['possible_actions'] ?? null,
            _links: EstimateLinks::fromArray($data['_links'] ?? null),
        );
    }
}
