<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * Page numbers for navigating the collection. Zero means there is no such page.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class PageLinks extends BaseResource
{
    public function __construct(
        /**
         * Previous page, or 0 on the first page.
         */
        public int $previous,
        /**
         * The page returned.
         */
        public int $self,
        /**
         * Next page, or 0 when this is the last one.
         */
        public int $next,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            previous: $data['previous'] ?? null,
            self: $data['self'] ?? null,
            next: $data['next'] ?? null,
        );
    }
}
