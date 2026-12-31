<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * A file sent along with the document.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class Attachment extends BaseResource
{
    public function __construct(
        /**
         * Identifier of the uploaded file.
         */
        public string $id,
        /**
         * Display name of the attachment, or null for the original file name.
         */
        public ?string $name,
        /**
         * Where to get the attachment.
         */
        public AttachmentLinks $_links,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            id: $data['id'] ?? null,
            name: $data['name'] ?? null,
            _links: AttachmentLinks::fromArray($data['_links'] ?? null),
        );
    }
}
