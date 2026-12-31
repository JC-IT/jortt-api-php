<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The organizations the access token may act on.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class OrganizationList extends BaseResource
{
    public function __construct(
        /**
         * Every organization the token may act on that is not blocked.
         *
         * @var list<OrganizationSummary>
         */
        public array $organizations,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            organizations: OrganizationSummary::fromList($data['organizations'] ?? null),
        );
    }
}
