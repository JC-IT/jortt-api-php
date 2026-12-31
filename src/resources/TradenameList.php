<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The tradenames of the organization.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class TradenameList extends BaseResource
{
    public function __construct(
        /**
         * The organization itself and every tradename that is not deleted, by `company_name`.
         *
         * @var list<Tradename>
         */
        public array $tradenames,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            tradenames: Tradename::fromList($data['tradenames'] ?? null),
        );
    }
}
