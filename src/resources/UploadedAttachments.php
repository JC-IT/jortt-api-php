<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The uploaded attachments.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class UploadedAttachments extends BaseResource
{
    public function __construct(
        /**
         * One per file sent, in the order the files were sent.
         *
         * @var list<UploadedAttachment>
         */
        public array $attachments,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            attachments: UploadedAttachment::fromList($data['attachments'] ?? null),
        );
    }
}
