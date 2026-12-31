<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The budgets of one month.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class MonthBudgets extends BaseResource
{
    public function __construct(
        /**
         * First day of the month.
         */
        public string $date,
        /**
         * The budgets of the month, in the order of the categories.
         *
         * @var list<Budget>
         */
        public array $budgets,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            date: $data['date'] ?? null,
            budgets: Budget::fromList($data['budgets'] ?? null),
        );
    }
}
