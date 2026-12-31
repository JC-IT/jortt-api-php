<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The profit and loss totals of one year, or of the year up to a month.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class ProfitAndLossSummary extends BaseResource
{
    public function __construct(
        /**
         * First day of the year the totals cover.
         */
        public string $start_date,
        /**
         * Last day the totals cover: the last day of the year, or of `to_month` when given.
         */
        public string $end_date,
        /**
         * Total revenue booked in the period, excl. VAT, positive.
         */
        public Amount $revenue,
        /**
         * Total costs booked in the period, excl. VAT, positive: costs of €1,000 are `1000.00`. Negative only when
         * more costs were credited than booked.
         */
        public Amount $costs,
        /**
         * Revenue less the costs, negative for a loss: revenue of €3,000 and costs of €1,000 give `2000.00`.
         */
        public Amount $result,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            start_date: $data['start_date'] ?? null,
            end_date: $data['end_date'] ?? null,
            revenue: Amount::fromArray($data['revenue'] ?? null),
            costs: Amount::fromArray($data['costs'] ?? null),
            result: Amount::fromArray($data['result'] ?? null),
        );
    }
}
