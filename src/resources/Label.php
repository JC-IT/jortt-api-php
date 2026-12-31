<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * A label of the organization. Invoices, expenses and customers carry labels through their
 * `label_ids`, and the profit and loss report can be filtered on them.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class Label extends BaseResource
{
    public function __construct(
        /**
         * Identifier of the label, the value a `label_ids` field takes.
         */
        public string $id,
        /**
         * Name of the label, unique within the organization.
         */
        public string $description,
        /**
         * What the label groups. `user_label` is a label created by hand, and is the category a label created through
         * this API gets. `group_label` is a customer group. `tradename_label` and `project_label` are created and kept
         * by jortt for each trade name and each project.
         *
         * @var 'tradename_label'|'project_label'|'user_label'|'group_label'
         */
        public string $category,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            id: $data['id'] ?? null,
            description: $data['description'] ?? null,
            category: $data['category'] ?? null,
        );
    }
}
