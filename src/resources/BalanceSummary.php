<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The balance sheet totals of one year, or of the year up to a month.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class BalanceSummary extends BaseResource
{
    public function __construct(
        /**
         * First day of the year the balance covers.
         */
        public string $start_date,
        /**
         * Date the balance is drawn up at: the last day of the year, or of `to_month` when given.
         */
        public string $end_date,
        /**
         * Total fixed assets (vaste activa), positive for a debit position, as assets are.
         */
        public Amount $fixed_assets,
        /**
         * Total current assets (vlottende activa), positive for a debit position: receivables of €3,000 are
         * `3000.00`.
         */
        public Amount $current_assets,
        /**
         * Total equity (eigen vermogen), positive for a credit position. Negative when the equity is negative, as after
         * a loss larger than what was put in.
         */
        public Amount $equity,
        /**
         * Total other liabilities (overige passiva), positive for a credit position: debts of €1,500 are `1500.00`.
         */
        public Amount $other_liabilities,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            start_date: $data['start_date'] ?? null,
            end_date: $data['end_date'] ?? null,
            fixed_assets: Amount::fromArray($data['fixed_assets'] ?? null),
            current_assets: Amount::fromArray($data['current_assets'] ?? null),
            equity: Amount::fromArray($data['equity'] ?? null),
            other_liabilities: Amount::fromArray($data['other_liabilities'] ?? null),
        );
    }
}
