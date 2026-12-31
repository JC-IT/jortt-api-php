<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * A receipt: a photo, scan or PDF of a purchase, uploaded to the inbox of the organization and attached
 * to an expense from there. `in_inbox` says whether it still waits in the inbox.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class Receipt extends BaseResource
{
    public function __construct(
        /**
         * Identifier of the receipt.
         */
        public string $id,
        /**
         * Name of the receipt, usually the file name it was uploaded with. Null for a receipt that was given none.
         */
        public ?string $description,
        /**
         * MIME type of the file, such as `image/jpeg` or `application/pdf`.
         */
        public ?string $file_type,
        /**
         * Size of the file in bytes.
         */
        public ?int $file_size,
        /**
         * How the receipt came in: `upload` uploaded by a user in a browser, `telefoon` uploaded from a phone or
         * through this API, `inbox` e-mailed to the organization's inbox address, `dropbox` from a connected Dropbox,
         * or `employee_upload` with an employee expense claim.
         *
         * @var 'upload'|'employee_upload'|'inbox'|'dropbox'|'telefoon'
         */
        public string $source,
        /**
         * Name of the user who uploaded the receipt, for the sources `upload` and `telefoon`. Null for the other
         * sources.
         */
        public ?string $uploaded_by,
        /**
         * The address the receipt was e-mailed from, for one that came in by e-mail. Null for the other sources.
         */
        public ?string $sender_email,
        /**
         * Identifier of the expense the receipt is attached to, or null while it is not attached to one.
         */
        public ?string $expense_id,
        /**
         * Whether the receipt waits in the inbox: it is attached to no expense and to no employee expense claim. A
         * receipt attached to an expense cannot be attached to another one.
         */
        public bool $in_inbox,
        /**
         * When the receipt was uploaded.
         */
        public string $created_at,
        /**
         * What text recognition read from the receipt. Null while the receipt has not been read yet, which takes a
         * moment after the upload, and when nothing could be read from it.
         */
        public ?ReceiptValue $receipt_value,
        /**
         * Where to act on the receipt, and the links to its files.
         */
        public ReceiptLinks $_links,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            id: $data['id'] ?? null,
            description: $data['description'] ?? null,
            file_type: $data['file_type'] ?? null,
            file_size: $data['file_size'] ?? null,
            source: $data['source'] ?? null,
            uploaded_by: $data['uploaded_by'] ?? null,
            sender_email: $data['sender_email'] ?? null,
            expense_id: $data['expense_id'] ?? null,
            in_inbox: $data['in_inbox'] ?? null,
            created_at: $data['created_at'] ?? null,
            receipt_value: isset($data['receipt_value']) ? ReceiptValue::fromArray($data['receipt_value']) : null,
            _links: ReceiptLinks::fromArray($data['_links'] ?? null),
        );
    }
}
