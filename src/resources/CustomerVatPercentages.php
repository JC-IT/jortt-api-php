<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The VAT percentages an invoice or estimate for the customer may carry today.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class CustomerVatPercentages extends BaseResource
{
    public function __construct(
        /**
         * The percentages, the highest first.
         *
         * @var list<Vat>
         */
        public array $vats,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            vats: Vat::fromList($data['vats'] ?? null),
        );
    }
}
