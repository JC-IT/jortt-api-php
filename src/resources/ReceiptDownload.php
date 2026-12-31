<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * A signed, short-lived link to the original file of a receipt.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class ReceiptDownload extends BaseResource
{
    public function __construct(
        /**
         * Absolute URL the file can be downloaded from without a token. It expires after ten minutes, so ask for it
         * right before downloading.
         */
        public string $download_location,
        /**
         * File name the download is served under, taken from the description of the receipt. Null when the receipt has
         * no description; the download then has a generated name.
         */
        public ?string $file_name,
        /**
         * MIME type of the file, such as `application/pdf`.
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
