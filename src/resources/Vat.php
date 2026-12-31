<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * A VAT percentage, expressed as a fraction. 21% is sent as `0.21`.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class Vat extends BaseResource
{
    public function __construct(
        /**
         * The percentage as a fraction.
         */
        public string $value,
        /**
         * VAT category, or null when none applies.
         */
        public ?string $category,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            value: $data['value'] ?? null,
            category: $data['category'] ?? null,
        );
    }
}
