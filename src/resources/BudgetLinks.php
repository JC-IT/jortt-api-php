<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The endpoints that act on the budget, as HAL link objects.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class BudgetLinks extends BaseResource
{
    public function __construct(
        /**
         * This budget. `GET` reads it, `PUT` an `amount` on the same `href` changes it and `DELETE` deletes it.
         */
        public Link $self,
        /**
         * `PATCH` here to create, change and remove the budgets of the month in one go.
         */
        public Link $month,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            self: Link::fromArray($data['self'] ?? null),
            month: Link::fromArray($data['month'] ?? null),
        );
    }
}
