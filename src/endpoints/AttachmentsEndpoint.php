<?php

declare(strict_types=1);

namespace JCIT\jortt\endpoints;

use JCIT\jortt\resources\UploadedAttachments;

/**
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 *
 * @see https://developer.jortt.nl/#tag-attachments
 *
 * @phpstan-type AttachmentUploadFileInput array{
 *     name: string,
 *     mime_type: 'image/bmp'|'image/x-windows-bmp'|'image/gif'|'image/jpeg'|'image/jpg'|'image/pjpeg'|'image/png'|'image/x-png'|'application/pdf'|'image/tif'|'image/x-tif'|'image/tiff'|'image/x-tiff'|'application/tif'|'application/x-tif'|'application/tiff'|'application/x-tiff'|'application/msword'|'application/vnd.openxmlformats-officedocument.wordprocessingml.document'|'application/vnd.ms-excel'|'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
 *     contents: string,
 * }
 * @phpstan-type AttachmentUploadsInput array{
 *     files: list<AttachmentUploadFileInput>,
 * }
 */
class AttachmentsEndpoint extends BaseEndpoint
{
    /**
     * Upload attachments.
     *
     * Uploads files to send along with an invoice or estimate, 1 to 10 in one call: each with its name,
     * its media type and its contents, base64-encoded, at most 10 MB each once decoded. Then send the
     * `id` of each in the `attachments` of `POST /v5/invoices/{id}/send` or
     * `POST /v5/estimates/{id}/send`.
     *
     * ```json
     * {"files": [{"name": "voorwaarden.pdf", "mime_type": "application/pdf", "contents": "JVBERi0xLjQK..."}]}
     * ```
     *
     * The 422 answers to expect, by `details[].key`:
     *
     * - `is_missing`, `is_invalid` (`params.invalid`): no files, more than 10, a file without a name or
     * with one over 255 characters, with a media type other than an image, a PDF, or a Word or Excel
     * document, or with contents that are not base64, are empty or are over 10 MB. `param` names the
     * field, as `files[1].contents`.
     *
     * Required scope: `invoicing:write`
     *
     * @param array<string, mixed> $data
     * @phpstan-param AttachmentUploadsInput $data
     */
    public function upload(array $data): UploadedAttachments
    {
        return $this->requestResource(
            UploadedAttachments::class,
            'POST',
            '/v5/attachments',
            body: $data,
        );
    }
}
