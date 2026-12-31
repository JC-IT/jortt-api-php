<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * One item of the balance report.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class BalanceItem extends BaseResource
{
    public function __construct(
        /**
         * The balance item, such as `balans_vorderingen` (accounts receivable) or `balans_liquide_middelen` (cash and
         * cash equivalents).
         */
        public string $key,
        /**
         * The side of the balance the item is listed under: `debit` for the assets, `credit` for the liabilities and
         * the equity.
         *
         * @var 'debit'|'credit'
         */
        public string $side,
        /**
         * The group within the side the item belongs to, such as `balans_vlottende_activa` (current assets).
         */
        public string $group,
        /**
         * The total of the item. An item holding a position that belongs on the other side of the balance, such as a
         * loss under `balans_onverdeelde_winst`, stands on that other side.
         */
        public SidedAmount $total,
        /**
         * The ledger accounts making up the item, the ones holding a zero position left out.
         *
         * @var list<BalanceLedgerAccount>
         */
        public array $ledger_accounts,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            key: $data['key'] ?? null,
            side: $data['side'] ?? null,
            group: $data['group'] ?? null,
            total: SidedAmount::fromArray($data['total'] ?? null),
            ledger_accounts: BalanceLedgerAccount::fromList($data['ledger_accounts'] ?? null),
        );
    }
}
