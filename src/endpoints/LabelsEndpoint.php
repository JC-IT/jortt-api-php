<?php

declare(strict_types=1);

namespace JCIT\jortt\endpoints;

use JCIT\jortt\resources\Label;
use JCIT\jortt\resources\LabelList;

/**
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 *
 * @see https://developer.jortt.nl/#tag-labels
 *
 * @phpstan-type LabelInput array{
 *     description: string,
 * }
 */
class LabelsEndpoint extends BaseEndpoint
{
    /**
     * Create a label.
     *
     * Creates a label in the `user_label` category, ready to put on invoices, expenses and
     * customers through their `label_ids`. Example: `{"description": "Webshop"}`.
     *
     * The 422 answers to expect, by `details[].key`:
     *
     * - `is_missing`, `is_invalid` (`params.invalid`): no `description`, or one of spaces only.
     * - `duplicate_label` (`operation.invalid`): another label of the organization, archived
     * or not, already has the description.
     *
     * Required scope: `invoicing:admin` or `bookkeeping:admin` or `hours_and_projects:admin`
     *
     * @param array<string, mixed> $data
     * @phpstan-param LabelInput $data
     */
    public function create(array $data): Label
    {
        return $this->requestResource(
            Label::class,
            'POST',
            '/v5/labels',
            body: $data,
        );
    }

    /**
     * List labels.
     *
     * Every label of the organization that is not archived, ordered by description. The
     * `id` of a label is what the `label_ids` of an invoice, expense or customer take.
     *
     * Required scope: `invoicing:read` or `bookkeeping:read` or `hours_and_projects:read`
     */
    public function list(): LabelList
    {
        return $this->requestResource(
            LabelList::class,
            'GET',
            '/v5/labels',
        );
    }
}
