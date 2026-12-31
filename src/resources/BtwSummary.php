<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The most recent VAT declaration periods and the VAT owed over each.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class BtwSummary extends BaseResource
{
    public function __construct(
        /**
         * The most recent declaration periods, newest first, at most four.
         *
         * @var list<BtwPeriodTotal>
         */
        public array $periods,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            periods: BtwPeriodTotal::fromList($data['periods'] ?? null),
        );
    }
}
