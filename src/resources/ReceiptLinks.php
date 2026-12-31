<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The endpoints that act on the receipt, and the signed links to its files, as HAL link objects.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class ReceiptLinks extends BaseResource
{
    public function __construct(
        /**
         * This receipt.
         */
        public Link $self,
        /**
         * A signed, short-lived link to the original file, answered by `GET /v5/inbox/receipts/{id}/download` with its
         * file name and MIME type. Ask for it right before downloading.
         */
        public Link $download,
        /**
         * A signed link straight to a preview of the receipt, an image at most 400 pixels wide or high, for showing in
         * a list. Unlike the other links its `href` is an absolute URL that expires after ten minutes, so take it from
         * a fresh response rather than storing it. `type` is the MIME type of the image. Null while the preview is
         * still being made, shortly after the upload, and for a file no preview could be made of.
         */
        public ?Link $thumbnail,
        /**
         * As `thumbnail`, but at most 1200 pixels wide or high, for showing the receipt on its own.
         */
        public ?Link $preview,
        /**
         * The expense the receipt is attached to, at `GET /v5/expenses/{id}`. Null for a receipt in the inbox, and for
         * one that belongs to an employee expense claim, which this API does not serve.
         */
        public ?Link $expense,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            self: Link::fromArray($data['self'] ?? null),
            download: Link::fromArray($data['download'] ?? null),
            thumbnail: isset($data['thumbnail']) ? Link::fromArray($data['thumbnail']) : null,
            preview: isset($data['preview']) ? Link::fromArray($data['preview']) : null,
            expense: isset($data['expense']) ? Link::fromArray($data['expense']) : null,
        );
    }
}
