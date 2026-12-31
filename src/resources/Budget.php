<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The amount budgeted for one revenue or cost category in one month.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class Budget extends BaseResource
{
    public function __construct(
        /**
         * Identifier of the budget.
         */
        public string $id,
        /**
         * Identifier of the revenue or cost category (ledger account) the budget is for.
         */
        public string $ledger_account_id,
        /**
         * First day of the month the budget is for.
         */
        public string $date,
        /**
         * The budgeted amount, positive for a revenue category and for a cost category alike: a cost budget of €250
         * is `250.00`. Negative when it was sent so.
         */
        public Amount $amount,
        /**
         * Where to act on the budget.
         */
        public BudgetLinks $_links,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            id: $data['id'] ?? null,
            ledger_account_id: $data['ledger_account_id'] ?? null,
            date: $data['date'] ?? null,
            amount: Amount::fromArray($data['amount'] ?? null),
            _links: BudgetLinks::fromArray($data['_links'] ?? null),
        );
    }
}
