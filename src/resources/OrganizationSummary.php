<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * An organization the access token may act on.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class OrganizationSummary extends BaseResource
{
    public function __construct(
        /**
         * Identifier of the organization, the value the `Organization-Id` header takes.
         */
        public string $id,
        /**
         * Legal name of the company.
         */
        public ?string $company_name,
        /**
         * Street and house number.
         */
        public ?string $street,
        /**
         * City.
         */
        public ?string $city,
        /**
         * Postal code.
         */
        public ?string $postal_code,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            id: $data['id'] ?? null,
            company_name: $data['company_name'] ?? null,
            street: $data['street'] ?? null,
            city: $data['city'] ?? null,
            postal_code: $data['postal_code'] ?? null,
        );
    }
}
