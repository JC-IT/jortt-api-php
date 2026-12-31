<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The balance report as at the end of a period.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class BalanceReport extends BaseResource
{
    public function __construct(
        /**
         * The period the report was asked for.
         */
        public ReportPeriod $period,
        /**
         * The date the position is stated at, the last day of the period.
         */
        public string $as_of_date,
        /**
         * The total of the assets.
         */
        public SidedAmount $total_debit,
        /**
         * The total of the liabilities and the equity, always equal to the total of the assets.
         */
        public SidedAmount $total_credit,
        /**
         * The items of the balance that hold a position, assets first. An item holding nothing is left out.
         *
         * @var list<BalanceItem>
         */
        public array $items,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            period: ReportPeriod::fromArray($data['period'] ?? null),
            as_of_date: $data['as_of_date'] ?? null,
            total_debit: SidedAmount::fromArray($data['total_debit'] ?? null),
            total_credit: SidedAmount::fromArray($data['total_credit'] ?? null),
            items: BalanceItem::fromList($data['items'] ?? null),
        );
    }
}
