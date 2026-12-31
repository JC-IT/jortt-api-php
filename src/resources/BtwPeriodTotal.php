<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * One VAT declaration period.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class BtwPeriodTotal extends BaseResource
{
    public function __construct(
        /**
         * The period declared over, e.g. `Q2 2026` for a quarterly declarer.
         */
        public string $period,
        /**
         * Status of the period, e.g. `current_btw_periode`, `ready_to_freeze`, `queued` or `closed`.
         */
        public string $status,
        /**
         * VAT owed over the period (section 5g of the declaration); negative when there is VAT to reclaim.
         */
        public Amount $total_vat,
        /**
         * What is still open on the period: the VAT declared when the period was closed, rounded to whole euros, less
         * the payments linked to it. Signed as `total_vat`: €42 declared of which €30 is paid is `12.00`, a refund
         * of €15 not yet received is `-15.00`, and `0.00` once it is settled. Kept while the period is reopened. Null
         * for a period that starts before 1 January 2027, and until the period is first closed.
         */
        public ?Amount $due_amount,
        /**
         * Where to read the declaration of the period.
         */
        public VatDeclarationLinks $_links,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            period: $data['period'] ?? null,
            status: $data['status'] ?? null,
            total_vat: Amount::fromArray($data['total_vat'] ?? null),
            due_amount: isset($data['due_amount']) ? Amount::fromArray($data['due_amount']) : null,
            _links: VatDeclarationLinks::fromArray($data['_links'] ?? null),
        );
    }
}
