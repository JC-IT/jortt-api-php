<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The schemes a Peppol participant identifier can use, per country.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class PeppolSchemeCatalog extends BaseResource
{
    public function __construct(
        /**
         * Every scheme an invoice recipient can be identified by.
         *
         * @var list<PeppolScheme>
         */
        public array $schemes,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            schemes: PeppolScheme::fromList($data['schemes'] ?? null),
        );
    }
}
