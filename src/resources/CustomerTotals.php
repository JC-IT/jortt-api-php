<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * What the customer has been invoiced, and what of it is still open.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class CustomerTotals extends BaseResource
{
    public function __construct(
        /**
         * Every sent invoice, excluding VAT.
         */
        public CustomerTotal $total_revenue,
        /**
         * The sent invoices still open, at what is still to be paid.
         */
        public CustomerTotal $total_due,
        /**
         * The open invoices past their due date, at what is still to be paid.
         */
        public CustomerTotal $total_late,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            total_revenue: CustomerTotal::fromArray($data['total_revenue'] ?? null),
            total_due: CustomerTotal::fromArray($data['total_due'] ?? null),
            total_late: CustomerTotal::fromArray($data['total_late'] ?? null),
        );
    }
}
