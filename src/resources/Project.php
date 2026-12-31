<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * A project, on which time and costs are registered to be invoiced to its customer.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class Project extends BaseResource
{
    public function __construct(
        /**
         * Identifier of the project.
         */
        public string $id,
        /**
         * Name of the project, unique within the organization.
         */
        public ?string $name,
        /**
         * Description of the project.
         */
        public ?string $description,
        /**
         * Reference printed on the invoices made from the project.
         */
        public ?string $reference,
        /**
         * Identifier of the customer the project is for. An internal project can carry one too, but is not invoiced to
         * it.
         */
        public ?string $customer_id,
        /**
         * Whether the project is internal. Nothing on an internal project is invoiced.
         */
        public ?bool $is_internal,
        /**
         * Whether the project is archived.
         */
        public ?bool $archived,
        /**
         * A description to suggest for new registrations. It is stored only: a registration takes the `description` it
         * is sent.
         */
        public ?string $default_registration_description,
        /**
         * When the project was created.
         */
        public string $created_at,
        /**
         * When the project was last changed.
         */
        public string $updated_at,
        /**
         * An hourly rate to suggest for time registrations, excl. VAT, positive. It is stored only, and a negative rate
         * is not refused: a registration takes the `amount` it is sent.
         */
        public ?UnitPriceAmount $default_hourly_rate,
        /**
         * Minutes registered on the project in the current month.
         */
        public int $minutes_this_month,
        /**
         * Minutes registered on the project in total.
         */
        public int $total_minutes,
        /**
         * Value of every registration on the project, time and costs, whatever its status. A registration with a
         * negative rate or quantity counts negative.
         */
        public Amount $total_value,
        /**
         * Where to act on the project.
         */
        public ProjectLinks $_links,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            id: $data['id'] ?? null,
            name: $data['name'] ?? null,
            description: $data['description'] ?? null,
            reference: $data['reference'] ?? null,
            customer_id: $data['customer_id'] ?? null,
            is_internal: $data['is_internal'] ?? null,
            archived: $data['archived'] ?? null,
            default_registration_description: $data['default_registration_description'] ?? null,
            created_at: $data['created_at'] ?? null,
            updated_at: $data['updated_at'] ?? null,
            default_hourly_rate: isset($data['default_hourly_rate']) ? UnitPriceAmount::fromArray($data['default_hourly_rate']) : null,
            minutes_this_month: $data['minutes_this_month'] ?? null,
            total_minutes: $data['total_minutes'] ?? null,
            total_value: Amount::fromArray($data['total_value'] ?? null),
            _links: ProjectLinks::fromArray($data['_links'] ?? null),
        );
    }
}
