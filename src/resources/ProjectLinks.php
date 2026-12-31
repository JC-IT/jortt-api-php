<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The endpoints that act on the project, as HAL link objects.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class ProjectLinks extends BaseResource
{
    public function __construct(
        /**
         * This project. `GET` reads it, `PUT` on the same `href` updates it and `DELETE` deletes it with every
         * registration on it.
         */
        public Link $self,
        /**
         * The customer the project is for. Null for an internal project.
         */
        public ?Link $customer,
        /**
         * `POST` the registrations to invoice here to create a draft invoice for the customer. Null for an internal
         * project, on which nothing is invoiced.
         */
        public ?Link $invoice,
        /**
         * The registrations on the project: `GET` lists them, with the date and status filters, and `POST` adds one.
         */
        public Link $line_items,
        /**
         * The registrations added up per period, with what is still to be invoiced set apart.
         */
        public Link $line_items_summary,
        /**
         * The users a registration can be made for: the values its `user_id` takes. Needs `hours_and_projects:write`.
         */
        public Link $users,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            self: Link::fromArray($data['self'] ?? null),
            customer: isset($data['customer']) ? Link::fromArray($data['customer']) : null,
            invoice: isset($data['invoice']) ? Link::fromArray($data['invoice']) : null,
            line_items: Link::fromArray($data['line_items'] ?? null),
            line_items_summary: Link::fromArray($data['line_items_summary'] ?? null),
            users: Link::fromArray($data['users'] ?? null),
        );
    }
}
