<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The endpoints that act on the registration, as HAL link objects.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class ProjectLineItemLinks extends BaseResource
{
    public function __construct(
        /**
         * This registration. `GET` reads it, `PUT` on the same `href` updates it and `DELETE` deletes it.
         */
        public Link $self,
        /**
         * The project the registration is on.
         */
        public Link $project,
        /**
         * The invoice the registration was invoiced on. Null while it is not invoiced.
         */
        public ?Link $invoice,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            self: Link::fromArray($data['self'] ?? null),
            project: Link::fromArray($data['project'] ?? null),
            invoice: isset($data['invoice']) ? Link::fromArray($data['invoice']) : null,
        );
    }
}
