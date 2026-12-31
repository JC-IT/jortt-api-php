<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * Totals over the invoices of the organization.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class InvoicesSummary extends BaseResource
{
    public function __construct(
        /**
         * Calendar year the `sent` totals cover.
         */
        public int $year,
        /**
         * Invoices with an invoice date in `year` that have been sent.
         */
        public InvoiceTotals $sent,
        /**
         * Invoices with an amount still due today, regardless of invoice date.
         */
        public InvoiceTotals $outstanding,
        /**
         * Outstanding invoices whose due date has passed.
         */
        public InvoiceTotals $overdue,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            year: $data['year'] ?? null,
            sent: InvoiceTotals::fromArray($data['sent'] ?? null),
            outstanding: InvoiceTotals::fromArray($data['outstanding'] ?? null),
            overdue: InvoiceTotals::fromArray($data['overdue'] ?? null),
        );
    }
}
