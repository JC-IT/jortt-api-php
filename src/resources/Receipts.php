<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The receipts made of the uploaded files.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class Receipts extends BaseResource
{
    public function __construct(
        /**
         * One per file sent, in the order the files were sent.
         *
         * @var list<Receipt>
         */
        public array $receipts,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            receipts: Receipt::fromList($data['receipts'] ?? null),
        );
    }
}
