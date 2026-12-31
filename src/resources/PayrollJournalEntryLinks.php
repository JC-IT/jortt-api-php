<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The endpoints that act on the payroll journal entry, as HAL link objects.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class PayrollJournalEntryLinks extends BaseResource
{
    public function __construct(
        /**
         * This payroll journal entry. `GET` reads it and `DELETE` on the same `href` deletes it.
         */
        public Link $self,
        /**
         * `PUT` the amounts here to replace those of the payroll journal entry. The same path books the month again
         * once this payroll journal entry is deleted.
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
