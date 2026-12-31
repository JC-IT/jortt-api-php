<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * An error.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class ErrorObject extends BaseResource
{
    public function __construct(
        /**
         * HTTP status code of the response.
         */
        public int $code,
        /**
         * Machine readable, constant key of the error, e.g. `params.invalid`.
         */
        public string $key,
        /**
         * Human readable description of the error.
         */
        public string $message,
        /**
         * Details of the error; empty when there are none.
         *
         * @var list<ErrorDetail>
         */
        public array $details,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            code: $data['code'] ?? null,
            key: $data['key'] ?? null,
            message: $data['message'] ?? null,
            details: ErrorDetail::fromList($data['details'] ?? null),
        );
    }
}
