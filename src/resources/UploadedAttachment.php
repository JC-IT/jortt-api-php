<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * An uploaded attachment.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class UploadedAttachment extends BaseResource
{
    public function __construct(
        /**
         * Identifier of the attachment: the `id` to send in the `attachments` of an invoice or estimate send.
         */
        public string $id,
        /**
         * File name the attachment is sent and downloads under.
         */
        public string $name,
        /**
         * Media type of the file.
         */
        public string $mime_type,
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
