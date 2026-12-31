<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * A discount over every line of the estimate.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class EstimateDiscount extends BaseResource
{
    public function __construct(
        /**
         * Description of the discount.
         */
        public ?string $description,
        /**
         * The discount as a fraction. 10% is `0.1`.
         */
        public string $percentage,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            description: $data['description'] ?? null,
            percentage: $data['percentage'] ?? null,
        );
    }
}
