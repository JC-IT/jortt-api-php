<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The endpoints that act on the start balance of the ledger account, as HAL link objects.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class LedgerAccountLinks extends BaseResource
{
    public function __construct(
        /**
         * The start balance of this ledger account. `GET` reads it, `PUT` an `amount` and a `side` on the same `href`
         * sets it.
         */
        public Link $self,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            self: Link::fromArray($data['self'] ?? null),
        );
    }
}
