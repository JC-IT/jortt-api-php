<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The asset (bedrijfsmiddel) an expense of type `asset` purchased, and how it depreciates.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class Asset extends BaseResource
{
    public function __construct(
        /**
         * Identifier of the asset.
         */
        public string $id,
        /**
         * Date the asset was purchased.
         */
        public string $purchase_date,
        /**
         * Date the asset was taken into use, from which it depreciates.
         */
        public ?string $usage_start_date,
        /**
         * Whether the asset depreciates.
         */
        public bool $is_amortized,
        /**
         * Months over which the asset depreciates in total, `54` for 4½ years. Null for an asset recorded before the
         * months were kept.
         */
        public ?int $duration_of_use_in_months,
        /**
         * Value the asset keeps at the end of its depreciation, never negative.
         */
        public Amount $residual_value,
        /**
         * The purchase price of the asset: excluding VAT, or including it when the VAT is reverse charged. Never
         * negative. An ordinary asset depreciates from it, one of the start balance from its `book_value` at `GET
         * /v5/start_balances/assets/{id}`.
         */
        public Amount $purchase_costs,
        /**
         * Whether the asset is part of the start balance: owned before the bookkeeping in jortt started. Such an asset
         * is changed with `PUT /v5/start_balances/assets/{id}`.
         */
        public bool $from_start_balance,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            id: $data['id'] ?? null,
            purchase_date: $data['purchase_date'] ?? null,
            usage_start_date: $data['usage_start_date'] ?? null,
            is_amortized: $data['is_amortized'] ?? null,
            duration_of_use_in_months: $data['duration_of_use_in_months'] ?? null,
            residual_value: Amount::fromArray($data['residual_value'] ?? null),
            purchase_costs: Amount::fromArray($data['purchase_costs'] ?? null),
            from_start_balance: $data['from_start_balance'] ?? null,
        );
    }
}
