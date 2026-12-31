<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * A person who owns the organization.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class OrganizationOwner extends BaseResource
{
    public function __construct(
        /**
         * Identifier of the user.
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
