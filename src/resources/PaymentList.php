<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The payments registered on an entity.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class PaymentList extends BaseResource
{
    public function __construct(
        /**
         * The payments, in the order they were registered.
         *
         * @var list<Payment>
         */
        public array $payments,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            payments: Payment::fromList($data['payments'] ?? null),
        );
    }
}
