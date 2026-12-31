<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * A file your email template sends along by default.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class SendSettingsAttachment extends BaseResource
{
    public function __construct(
        /**
         * Identifier of the file.
         */
        public string $id,
        /**
         * File name.
         */
        public ?string $name,
        /**
         * MIME type of the file.
         */
        public ?string $mime_type,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            id: $data['id'] ?? null,
            name: $data['name'] ?? null,
            mime_type: $data['mime_type'] ?? null,
        );
    }
}
