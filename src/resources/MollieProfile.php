<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * A website profile of the organization's Mollie account, which online payments are made to.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class MollieProfile extends BaseResource
{
    public function __construct(
        /**
         * Identifier of the profile at Mollie, such as `pfl_v9hTwCvYqw`.
         */
        public string $id,
        /**
         * Name of the profile, as the Mollie account shows it.
         */
        public string $name,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            id: $data['id'] ?? null,
            name: $data['name'] ?? null,
        );
    }
}
