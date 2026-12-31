<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * Summaries per period, the most recent first.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class ProjectLineItemsSummaryList extends BaseResource
{
    public function __construct(
        /**
         * One summary per period with registrations.
         *
         * @var list<ProjectLineItemsSummary>
         */
        public array $summaries,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            summaries: ProjectLineItemsSummary::fromList($data['summaries'] ?? null),
        );
    }
}
