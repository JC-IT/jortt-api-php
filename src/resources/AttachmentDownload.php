<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * Where to download an attachment from.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class AttachmentDownload extends BaseResource
{
    public function __construct(
        /**
         * URL the file can be downloaded from. It expires after 10 minutes.
         */
        public string $download_location,
        /**
         * Name the file downloads as: the name it was attached under, else the name it was uploaded with.
         */
        public ?string $file_name,
        /**
         * Media type of the file, such as `application/pdf`.
         */
        public ?string $mime_type,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            download_location: $data['download_location'] ?? null,
            file_name: $data['file_name'] ?? null,
            mime_type: $data['mime_type'] ?? null,
        );
    }
}
