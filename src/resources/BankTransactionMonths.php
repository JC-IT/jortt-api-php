<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The months in which a bank account has transactions.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class BankTransactionMonths extends BaseResource
{
    public function __construct(
        /**
         * The first day of each month with at least one transaction, newest first.
         *
         * @var list<string>
         */
        public array $months,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            months: $data['months'] ?? null,
        );
    }
}
