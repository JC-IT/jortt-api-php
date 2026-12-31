<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * A monetary amount.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class Amount extends BaseResource
{
    public function __construct(
        /**
         * The amount, with two decimals.
         */
        public string $value,
        /**
         * ISO 4217 currency code.
         */
        public string $currency,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            value: $data['value'] ?? null,
            currency: $data['currency'] ?? null,
        );
    }
}
