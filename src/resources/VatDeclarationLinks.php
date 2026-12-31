<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The endpoints related to a VAT declaration period, as HAL link objects.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class VatDeclarationLinks extends BaseResource
{
    public function __construct(
        /**
         * The declaration of the period, with the amounts per question. `GET` reads it.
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
