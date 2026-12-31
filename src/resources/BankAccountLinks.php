<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The endpoints that act on the bank account, as HAL link objects.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class BankAccountLinks extends BaseResource
{
    public function __construct(
        /**
         * The bank account itself.
         */
        public Link $self,
        /**
         * The transactions of the bank account, newest first, a page at a time.
         */
        public Link $bank_transactions,
        /**
         * `PUT` here to set the description of the bank account. Needs `bookkeeping:admin`.
         */
        public Link $description,
        /**
         * `PUT` here to archive the bank account on a date, or to restore it. Needs `bookkeeping:admin`. Not part of
         * the public API: it answers 404.
         */
        public Link $archived,
        /**
         * `DELETE` here to delete the bank account with its transactions. Needs `bookkeeping:admin`. Not part of the
         * public API: it answers 404.
         */
        public Link $delete,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            self: Link::fromArray($data['self'] ?? null),
            bank_transactions: Link::fromArray($data['bank_transactions'] ?? null),
            description: Link::fromArray($data['description'] ?? null),
            archived: Link::fromArray($data['archived'] ?? null),
            delete: Link::fromArray($data['delete'] ?? null),
        );
    }
}
