<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The profit and loss report over a period.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class ProfitAndLossReport extends BaseResource
{
    public function __construct(
        /**
         * The period the report covers.
         */
        public ReportPeriod $period,
        /**
         * The sections that hold something over the period, in the order of `key`. A section with nothing booked in it
         * is left out.
         *
         * @var list<ProfitAndLossSection>
         */
        public array $sections,
        /**
         * Revenue minus costs. A profit stands on the credit side, a loss on the debit side.
         */
        public SidedAmount $possible_profit,
        /**
         * Revenue minus costs, corrected for the result from participations and for extraordinary income and expenses.
         */
        public SidedAmount $profit_before_tax,
        /**
         * The profit over the period, profit tax included.
         */
        public SidedAmount $profit,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            period: ReportPeriod::fromArray($data['period'] ?? null),
            sections: ProfitAndLossSection::fromList($data['sections'] ?? null),
            possible_profit: SidedAmount::fromArray($data['possible_profit'] ?? null),
            profit_before_tax: SidedAmount::fromArray($data['profit_before_tax'] ?? null),
            profit: SidedAmount::fromArray($data['profit'] ?? null),
        );
    }
}
