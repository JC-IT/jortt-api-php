<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The labels of the organization.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class LabelList extends BaseResource
{
    public function __construct(
        /**
         * Every label that is not archived, of every category, by description.
         *
         * @var list<Label>
         */
        public array $labels,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            labels: Label::fromList($data['labels'] ?? null),
        );
    }
}
