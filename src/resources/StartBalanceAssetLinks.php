<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The endpoints that act on the asset, as HAL link objects.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class StartBalanceAssetLinks extends BaseResource
{
    public function __construct(
        /**
         * The asset. `GET` reads it, `PUT` the same fields as on create changes it, `DELETE` removes it.
         */
        public Link $self,
        /**
         * The expense that carries the asset, which `GET /v5/expenses` lists as well.
         */
        public Link $expense,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            self: Link::fromArray($data['self'] ?? null),
            expense: Link::fromArray($data['expense'] ?? null),
        );
    }
}
