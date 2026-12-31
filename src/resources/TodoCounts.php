<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * Counts of the organization's open todos.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class TodoCounts extends BaseResource
{
    public function __construct(
        /**
         * One entry per todo kind with at least one open todo; snoozed todos are not counted.
         *
         * @var list<TodoCategoryCount>
         */
        public array $counts,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            counts: TodoCategoryCount::fromList($data['counts'] ?? null),
        );
    }
}
