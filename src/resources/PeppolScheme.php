<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * One Peppol participant identifier scheme.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class PeppolScheme extends BaseResource
{
    public function __construct(
        /**
         * ISO 3166-1 alpha-2 code of the country the scheme applies to.
         */
        public string $country_code,
        /**
         * Code of the scheme, as used in a Peppol participant identifier.
         */
        public string $scheme_code,
        /**
         * Whether the scheme identifies a legal entity or a tax registration.
         *
         * @var 'legal'|'tax'
         */
        public string $scheme_type,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            country_code: $data['country_code'] ?? null,
            scheme_code: $data['scheme_code'] ?? null,
            scheme_type: $data['scheme_type'] ?? null,
        );
    }
}
