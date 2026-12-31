<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * A person or client with access to the organization, whom a registration on a project can be
 * made for. A registration on a project names one through its `user_id`.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class User extends BaseResource
{
    public function __construct(
        /**
         * Identifier of the user, the value the `user_id` of a registration holds.
         */
        public string $id,
        /**
         * Full name of the user.
         */
        public ?string $full_name,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            id: $data['id'] ?? null,
            full_name: $data['full_name'] ?? null,
        );
    }
}
