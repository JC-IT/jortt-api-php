<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * Where to fetch the estimate PDF.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class EstimateDownload extends BaseResource
{
    public function __construct(
        /**
         * URL the PDF can be downloaded from. It expires after 10 minutes.
         */
        public string $download_location,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            download_location: $data['download_location'] ?? null,
        );
    }
}
