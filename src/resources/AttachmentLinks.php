<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * Where to get the attachment, as a HAL link object.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class AttachmentLinks extends BaseResource
{
    public function __construct(
        /**
         * `GET` here for a URL to download the file from, valid for 10 minutes, with the file name and media type it
         * downloads as. The link itself answers JSON, not the file.
         */
        public Link $download,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            download: Link::fromArray($data['download'] ?? null),
        );
    }
}
