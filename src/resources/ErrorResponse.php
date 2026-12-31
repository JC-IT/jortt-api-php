<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * An error response.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class ErrorResponse extends BaseResource
{
    public function __construct(
        /**
         * The error.
         */
        public ErrorObject $error,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            error: ErrorObject::fromArray($data['error'] ?? null),
        );
    }
}
