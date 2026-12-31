<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * An asset that depreciates (bedrijfsmiddel) the organization owned before its bookkeeping in
 * Jortt started. It is booked on the start balance date for what it was worth then, and
 * depreciates from the start date on.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class StartBalanceAsset extends BaseResource
{
    public function __construct(
        /**
         * Identifier of the asset.
         */
        public string $id,
        /**
         * Identifier of the expense that carries the asset.
         */
        public string $expense_id,
        /**
         * What the asset is, e.g. `Machine`.
         */
        public string $description,
        /**
         * Identifier of the asset ledger account it is booked on.
         */
        public string $ledger_account_id,
        /**
         * What the asset was worth on the start balance date, the value the balance sheet shows. Positive.
         */
        public Amount $book_value,
        /**
         * What the asset was bought for, never negative. The book value when it was not sent.
         */
        public Amount $purchase_costs,
        /**
         * Whether the asset depreciates.
         */
        public bool $is_amortized,
        /**
         * Months the asset depreciates over from the start date on.
         */
        public int $duration_of_use_in_months,
        /**
         * Value the asset keeps at the end of its depreciation, never negative.
         */
        public Amount $residual_value,
        /**
         * Where to act on the asset.
         */
        public StartBalanceAssetLinks $_links,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            id: $data['id'] ?? null,
            expense_id: $data['expense_id'] ?? null,
            description: $data['description'] ?? null,
            ledger_account_id: $data['ledger_account_id'] ?? null,
            book_value: Amount::fromArray($data['book_value'] ?? null),
            purchase_costs: Amount::fromArray($data['purchase_costs'] ?? null),
            is_amortized: $data['is_amortized'] ?? null,
            duration_of_use_in_months: $data['duration_of_use_in_months'] ?? null,
            residual_value: Amount::fromArray($data['residual_value'] ?? null),
            _links: StartBalanceAssetLinks::fromArray($data['_links'] ?? null),
        );
    }
}
