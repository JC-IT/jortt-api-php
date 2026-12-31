<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * A suggested line, drawn from your articles and recently invoiced lines.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class LineItemSuggestion extends BaseResource
{
    public function __construct(
        /**
         * Description of the suggested line.
         */
        public ?string $description,
        /**
         * Suggested number of units.
         */
        public ?string $quantity,
        /**
         * Suggested price of one unit, in the sign of the line it is drawn from: negative when that line had a negative
         * price.
         */
        public ?UnitPriceAmount $amount,
        /**
         * The VAT percentage the suggestion carries, valid for this document today.
         */
        public ?Vat $vat,
        /**
         * Ledger account the suggested line books on.
         */
        public ?string $ledger_account_id,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            description: $data['description'] ?? null,
            quantity: $data['quantity'] ?? null,
            amount: isset($data['amount']) ? UnitPriceAmount::fromArray($data['amount']) : null,
            vat: isset($data['vat']) ? Vat::fromArray($data['vat']) : null,
            ledger_account_id: $data['ledger_account_id'] ?? null,
        );
    }
}
