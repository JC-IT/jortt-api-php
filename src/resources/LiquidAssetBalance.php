<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The bookkept balance of one other liquid asset.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class LiquidAssetBalance extends BaseResource
{
    public function __construct(
        /**
         * Kind of asset, e.g. `mollie`, `paypal` or `credit_card`.
         */
        public string $type,
        /**
         * Description the organization gave the asset, or null.
         */
        public ?string $description,
        /**
         * Balance as bookkept, through the current month: positive for money held, negative for money owed, as on a
         * credit card.
         */
        public Amount $balance,
        /**
         * Place of the liquid asset in the saved order of the cash and the bank accounts, counted from 0 over the bank
         * accounts, the cash and the liquid assets together.
         */
        public int $position,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            type: $data['type'] ?? null,
            description: $data['description'] ?? null,
            balance: Amount::fromArray($data['balance'] ?? null),
            position: $data['position'] ?? null,
        );
    }
}
