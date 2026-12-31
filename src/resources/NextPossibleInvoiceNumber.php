<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The number the invoice would get if it were sent today.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class NextPossibleInvoiceNumber extends BaseResource
{
    public function __construct(
        /**
         * The next possible invoice number, following your numbering settings.
         */
        public string $next_possible_invoice_number,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            next_possible_invoice_number: $data['next_possible_invoice_number'] ?? null,
        );
    }
}
