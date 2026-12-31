<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * One section of the profit and loss report.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class ProfitAndLossSection extends BaseResource
{
    public function __construct(
        /**
         * `opbrengsten` (revenue), `kosten` (costs), `resultaat_uit_deelnemingen` (result from participations),
         * `buitengewone_baten_en_lasten` (extraordinary income and expenses) or `winstbelasting` (profit tax).
         *
         * @var 'opbrengsten'|'kosten'|'resultaat_uit_deelnemingen'|'buitengewone_baten_en_lasten'|'winstbelasting'
         */
        public string $key,
        /**
         * The side the section is booked on: `credit` for a section that adds to the profit, `debit` for one that
         * subtracts from it.
         *
         * @var 'debit'|'credit'
         */
        public string $side,
        /**
         * The total of the section over the period. A section credited back more than it was booked stands on the other
         * side.
         */
        public SidedAmount $total,
        /**
         * The ledger accounts of the section, flattened depth first: every account is followed by the accounts booked
         * under it, and accounts sharing a parent come in descending order of the absolute value of their amount. An
         * account with nothing on it and nothing under it is left out; one whose children cancel each other out stays,
         * so a `parent_id` below depth 1 is always in the list.
         *
         * @var list<ProfitAndLossLedgerAccount>
         */
        public array $ledger_accounts,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            key: $data['key'] ?? null,
            side: $data['side'] ?? null,
            total: SidedAmount::fromArray($data['total'] ?? null),
            ledger_accounts: ProfitAndLossLedgerAccount::fromList($data['ledger_accounts'] ?? null),
        );
    }
}
