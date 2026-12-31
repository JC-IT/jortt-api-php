<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * A number of invoices and the amount they add up to.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class InvoiceTotals extends BaseResource
{
    public function __construct(
        /**
         * Number of invoices.
         */
        public int $count,
        /**
         * Their total amount, including VAT, positive. A credit invoice counts negative, so it lowers the total.
         */
        public Amount $amount,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            count: $data['count'] ?? null,
            amount: Amount::fromArray($data['amount'] ?? null),
        );
    }
}
