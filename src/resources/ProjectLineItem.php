<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * A registration on a project: time spent, as minutes at an hourly rate, or a cost, as a
 * quantity at a price. On an internal project every registration reads as `nonbillable`.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class ProjectLineItem extends BaseResource
{
    public function __construct(
        /**
         * Identifier of the registration, unique within the project.
         */
        public int $id,
        /**
         * Identifier of the project.
         */
        public string $project_id,
        /**
         * Description of the registration.
         */
        public ?string $description,
        /**
         * Date the registration is on.
         */
        public ?string $date,
        /**
         * Whether the registration is still to be invoiced, was invoiced, is a concept, or is not to be invoiced at
         * all.
         *
         * @var 'concept'|'billable'|'invoiced'|'nonbillable'|null
         */
        public ?string $status,
        /**
         * Whether the registration is time or a cost.
         *
         * @var 'time_registration'|'cost'|null
         */
        public ?string $line_item_type,
        /**
         * Identifier of the invoice it was invoiced on, or null.
         */
        public ?string $invoice_id,
        /**
         * Identifier of the user who made the registration; `user_name` names them.
         */
        public ?string $user_id,
        /**
         * When the registration was made.
         */
        public string $created_at,
        /**
         * When the registration was last changed.
         */
        public string $updated_at,
        /**
         * Hourly rate of a time registration, price of one unit of a cost. Negative when it was sent so.
         */
        public ?UnitPriceAmount $amount,
        /**
         * Minutes of a time registration; null for a cost.
         */
        public ?int $minutes,
        /**
         * Units of a cost; null for a time registration.
         */
        public ?string $quantity,
        /**
         * Minutes as hours times the rate, or units times the price: negative when the rate or the quantity is.
         */
        public ?Amount $total_amount,
        /**
         * Name of the user who made the registration: `No user registered` without a user, `Deleted user` once the user
         * no longer exists.
         */
        public string $user_name,
        /**
         * Where to act on the registration.
         */
        public ProjectLineItemLinks $_links,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            id: $data['id'] ?? null,
            project_id: $data['project_id'] ?? null,
            description: $data['description'] ?? null,
            date: $data['date'] ?? null,
            status: $data['status'] ?? null,
            line_item_type: $data['line_item_type'] ?? null,
            invoice_id: $data['invoice_id'] ?? null,
            user_id: $data['user_id'] ?? null,
            created_at: $data['created_at'] ?? null,
            updated_at: $data['updated_at'] ?? null,
            amount: isset($data['amount']) ? UnitPriceAmount::fromArray($data['amount']) : null,
            minutes: $data['minutes'] ?? null,
            quantity: $data['quantity'] ?? null,
            total_amount: isset($data['total_amount']) ? Amount::fromArray($data['total_amount']) : null,
            user_name: $data['user_name'] ?? null,
            _links: ProjectLineItemLinks::fromArray($data['_links'] ?? null),
        );
    }
}
