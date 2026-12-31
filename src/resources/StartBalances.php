<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The start balance (beginbalans) of the organization: the balance sheet its bookkeeping in jortt
 * starts from, booked on the day before the start date.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class StartBalances extends BaseResource
{
    public function __construct(
        /**
         * First day of the bookkeeping in jortt. Null until it is set; nothing can be entered before.
         */
        public ?string $start_date,
        /**
         * The day the start balance is booked on: the day before `start_date`, so `2025-12-31` for a start date of
         * `2026-01-01`. The amounts are the closing balance of that day.
         */
        public ?string $start_balance_date,
        /**
         * Whether the organization kept books before it started in jortt, and so has a balance to carry over. Null
         * until it is answered.
         */
        public ?bool $from_other_administration,
        /**
         * Whether the start balance is open for changes. False once it is finished.
         */
        public bool $editing,
        /**
         * Whether `start_balance_date` falls in a closed bookkeeping year. The start balance can then not be changed
         * until the year is reopened.
         */
        public bool $in_closed_year,
        /**
         * The dates `start_date` can be set to, newest first. Only 1 January while `from_other_administration` is true;
         * sending it as false offers every month again.
         *
         * @var list<string>
         */
        public array $available_start_dates,
        /**
         * The ledger accounts a start balance can be set on as one amount, each with what it holds.
         *
         * @var list<LedgerAccountStartBalance>
         */
        public array $ledger_accounts,
        /**
         * The assets that depreciate (bedrijfsmiddelen) on the start balance.
         *
         * @var list<StartBalanceAsset>
         */
        public array $assets,
        /**
         * Where to act on the start balance.
         */
        public StartBalancesLinks $_links,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            start_date: $data['start_date'] ?? null,
            start_balance_date: $data['start_balance_date'] ?? null,
            from_other_administration: $data['from_other_administration'] ?? null,
            editing: $data['editing'] ?? null,
            in_closed_year: $data['in_closed_year'] ?? null,
            available_start_dates: $data['available_start_dates'] ?? null,
            ledger_accounts: LedgerAccountStartBalance::fromList($data['ledger_accounts'] ?? null),
            assets: StartBalanceAsset::fromList($data['assets'] ?? null),
            _links: StartBalancesLinks::fromArray($data['_links'] ?? null),
        );
    }
}
