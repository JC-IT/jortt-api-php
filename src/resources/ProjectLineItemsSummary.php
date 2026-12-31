<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The registrations of one period added up, rounded per registration as the invoice rounds them.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class ProjectLineItemsSummary extends BaseResource
{
    public function __construct(
        /**
         * The period: `2026`, `2026-03` or `2026-03-15`, depending on the grouping.
         */
        public string $period,
        /**
         * Minutes registered in the period.
         */
        public int $total_minutes,
        /**
         * Minutes registered in the period that are still to be invoiced.
         */
        public int $due_minutes,
        /**
         * Value of every registration in the period. A registration with a negative rate or quantity counts negative.
         */
        public Amount $total_amount,
        /**
         * Value of the registrations still to be invoiced. A registration with a negative rate or quantity counts
         * negative.
         */
        public Amount $due_amount,
        /**
         * Value of the costs in the period. A registration with a negative rate or quantity counts negative.
         */
        public Amount $costs_amount,
        /**
         * Value of the costs still to be invoiced. A registration with a negative rate or quantity counts negative.
         */
        public Amount $due_costs,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            period: $data['period'] ?? null,
            total_minutes: $data['total_minutes'] ?? null,
            due_minutes: $data['due_minutes'] ?? null,
            total_amount: Amount::fromArray($data['total_amount'] ?? null),
            due_amount: Amount::fromArray($data['due_amount'] ?? null),
            costs_amount: Amount::fromArray($data['costs_amount'] ?? null),
            due_costs: Amount::fromArray($data['due_costs'] ?? null),
        );
    }
}
