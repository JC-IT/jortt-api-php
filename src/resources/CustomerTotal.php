<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * A sum over invoices of the customer, with the number of invoices it covers.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class CustomerTotal extends BaseResource
{
    public function __construct(
        /**
         * The sum, positive for what was invoiced or is still to be paid. A credit invoice counts negative, so it
         * lowers the sum.
         */
        public Amount $amount,
        /**
         * Number of invoices summed.
         */
        public int $count,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            amount: Amount::fromArray($data['amount'] ?? null),
            count: $data['count'] ?? null,
        );
    }
}
