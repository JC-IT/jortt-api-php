<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The VAT of an expense at one percentage.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class VatLineItem extends BaseResource
{
    public function __construct(
        /**
         * The VAT percentage, or null for VAT that follows no standard percentage.
         */
        public ?Vat $vat,
        /**
         * The VAT amount, with the same sign as the total of the expense.
         */
        public Amount $vat_amount,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            vat: isset($data['vat']) ? Vat::fromArray($data['vat']) : null,
            vat_amount: Amount::fromArray($data['vat_amount'] ?? null),
        );
    }
}
