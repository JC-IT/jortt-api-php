<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The bookkept balances of the organization's bank accounts, cash and other liquid assets.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class CashAndBankSummary extends BaseResource
{
    public function __construct(
        /**
         * The bank accounts that are not archived, by `position`.
         *
         * @var list<BankAccountBalance>
         */
        public array $bank_accounts,
        /**
         * Balance of the cash (kas) ledger account: positive for cash in hand, negative when more was booked out than
         * in.
         */
        public Amount $cash,
        /**
         * Other liquid assets, such as a Mollie or PayPal balance, by `position`.
         *
         * @var list<LiquidAssetBalance>
         */
        public array $liquid_assets,
        /**
         * Place of the cash in the saved order of the cash and the bank accounts, counted from 0 over the bank
         * accounts, the cash and the liquid assets together.
         */
        public int $cash_position,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            bank_accounts: BankAccountBalance::fromList($data['bank_accounts'] ?? null),
            cash: Amount::fromArray($data['cash'] ?? null),
            liquid_assets: LiquidAssetBalance::fromList($data['liquid_assets'] ?? null),
            cash_position: $data['cash_position'] ?? null,
        );
    }
}
