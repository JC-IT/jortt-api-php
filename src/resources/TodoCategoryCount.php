<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The number of open todos of one kind.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class TodoCategoryCount extends BaseResource
{
    public function __construct(
        /**
         * Machine name of the todo kind, e.g. `draft_invoices`.
         */
        public string $category,
        /**
         * Human-readable description of the todo kind, in English. It may contain HTML.
         */
        public ?string $description,
        /**
         * Number of open todos of this kind.
         */
        public int $count,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            category: $data['category'] ?? null,
            description: $data['description'] ?? null,
            count: $data['count'] ?? null,
        );
    }
}
