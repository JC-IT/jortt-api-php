<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The period a report covers.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class ReportPeriod extends BaseResource
{
    public function __construct(
        /**
         * First day of the period.
         */
        public string $start_date,
        /**
         * Last day of the period.
         */
        public string $end_date,
        /**
         * Length of the period.
         *
         * @var 'year'|'quarter'|'month'
         */
        public string $cycle,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            start_date: $data['start_date'] ?? null,
            end_date: $data['end_date'] ?? null,
            cycle: $data['cycle'] ?? null,
        );
    }
}
