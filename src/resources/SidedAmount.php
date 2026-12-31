<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * An amount and the side of the ledger it stands on. The amount itself is never negative.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class SidedAmount extends BaseResource
{
    public function __construct(
        /**
         * The amount, never negative.
         */
        public Amount $amount,
        /**
         * The side the amount stands on.
         *
         * @var 'debit'|'credit'
         */
        public string $side,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            amount: Amount::fromArray($data['amount'] ?? null),
            side: $data['side'] ?? null,
        );
    }
}
