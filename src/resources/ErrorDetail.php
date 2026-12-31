<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * One reason the request failed.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class ErrorDetail extends BaseResource
{
    public function __construct(
        /**
         * Machine readable key of the detail, e.g. `is_missing`, or the reason a value failed validation, `too_long`.
         */
        public string $key,
        /**
         * Human readable description of the detail.
         */
        public string $message,
        /**
         * Path of the parameter the detail is about, e.g. `customer.name`, or null when it is not about one.
         */
        public ?string $param,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            key: $data['key'] ?? null,
            message: $data['message'] ?? null,
            param: $data['param'] ?? null,
        );
    }
}
