<?php

declare(strict_types=1);

namespace JCIT\jortt\endpoints;

use JCIT\jortt\Page;
use JCIT\jortt\resources\Receipt;
use JCIT\jortt\resources\ReceiptDownload;
use JCIT\jortt\resources\Receipts;

/**
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 *
 * @see https://developer.jortt.nl/#tag-inbox
 *
 * @phpstan-type DeleteInput array{
 *     ids: list<string>,
 * }
 * @phpstan-type UploadFileInput array{
 *     name: string,
 *     contents: string,
 * }
 * @phpstan-type UploadsInput array{
 *     files: list<UploadFileInput>,
 * }
 */
class InboxEndpoint extends BaseEndpoint
{
    /**
     * Delete receipts.
     *
     * Deletes the receipts named in `ids` from the inbox, with their files. Either all of them are deleted
     * or none is. Deleting takes admin access to the inbox.
     *
     * - 404 `resource.not_found` when an id is not a receipt you can see; `details[].param` names each
     * one, as `ids[2]`.
     * - 422 `operation.invalid` with the detail `added_to_expense` on `ids[n]` for a
     * receipt attached to an expense: take it off with `DELETE /v5/expenses/{id}/receipt`, or delete
     * the expense.
     * - 422 `operation.invalid` with the detail `added_to_employee_expense` on `ids[n]` for a
     * receipt on an employee's expense claim. This API does not serve expense claims, so such a
     * receipt cannot be deleted through it: leave it out of `ids`.
     * - 422 `params.invalid` for an empty list, more than 100 ids or an id listed twice; ids that differ
     * only in case are the same id.
     *
     * Required scope: `inbox:admin`
     *
     * @param array<string, mixed> $data
     * @phpstan-param DeleteInput $data
     */
    public function deleteMultipleReceipts(array $data): void
    {
        $this->client->request(
            'POST',
            '/v5/inbox/receipts/delete',
            body: $data,
        );
    }

    /**
     * Delete a receipt.
     *
     * Deletes one receipt from the inbox, with its file. Deleting takes admin access to the inbox. Several
     * are deleted together with `POST /v5/inbox/receipts/delete`.
     *
     * - 422 `operation.invalid` with the detail `added_to_expense` for a receipt attached to an expense:
     * take it off with `DELETE /v5/expenses/{id}/receipt`, or delete the expense.
     * - 422 `operation.invalid` with the detail `added_to_employee_expense` for a receipt on an
     * employee's expense claim. This API does not serve expense claims, so such a receipt cannot be
     * deleted through it.
     *
     * Required scope: `inbox:admin`
     *
     * @param string $id Identifier of the receipt.
     */
    public function deleteReceipt(string $id): void
    {
        $this->client->request(
            'DELETE',
            $this->path('/v5/inbox/receipts/{id}', ['id' => $id]),
        );
    }

    /**
     * Get a download link for the original file of a receipt.
     *
     * A signed link to the original file, valid for ten minutes, with the file name and MIME type the
     * download comes with. The link needs no token, so ask for it right before downloading rather
     * than storing it. A receipt uploaded by another user is 404 for a user with less than admin
     * access to the inbox.
     *
     * Required scope: `inbox:read`
     *
     * @param string $id Identifier of the receipt.
     */
    public function downloadReceipt(string $id): ReceiptDownload
    {
        return $this->requestResource(
            ReceiptDownload::class,
            'GET',
            $this->path('/v5/inbox/receipts/{id}/download', ['id' => $id]),
        );
    }

    /**
     * Get a receipt.
     *
     * One receipt, with what text recognition read from it under `receipt_value`, and in `_links` a
     * signed link to its preview. A receipt uploaded by another user is 404 for a user with less than
     * admin access to the inbox.
     *
     * Required scope: `inbox:read`
     *
     * @param string $id Identifier of the receipt.
     */
    public function getReceipt(string $id): Receipt
    {
        return $this->requestResource(
            Receipt::class,
            'GET',
            $this->path('/v5/inbox/receipts/{id}', ['id' => $id]),
        );
    }

    /**
     * List receipts.
     *
     * The receipts of the organization, newest upload first, 100 per page. By default only the ones
     * in the inbox: attached to no expense and to no employee expense claim, so the ones that can be
     * attached to an expense with `POST /v5/expenses/{id}/receipt`. `scope=attached` lists the ones
     * attached to an expense, with `_links.expense` saying which; `scope=all` lists every receipt,
     * with `in_inbox` saying which ones still wait.
     *
     * A user with less than admin access to the inbox sees only the receipts they uploaded
     * themselves; an admin sees them all.
     *
     * Required scope: `inbox:read`
     *
     * @param 'in_inbox'|'attached'|'all'|null $scope `in_inbox` for the receipts waiting in the inbox, the default; `attached` for the ones attached to an expense; `all` for every receipt.
     * @param int|null $page Page to return. Defaults to the first.
     * @return Page<Receipt>
     */
    public function listReceipts(?string $scope = null, ?int $page = null): Page
    {
        return $this->requestPage(
            Receipt::class,
            '/v5/inbox/receipts',
            query: [
                'scope' => $scope,
                'page' => $page,
            ],
        );
    }

    /**
     * Upload receipts.
     *
     * Puts files in the inbox, 1 to 10 in one call: each with its name and its contents, base64-encoded.
     * Each becomes a receipt named after its file and typed by its content, which has to be an image
     * or a PDF of at most 10 MB; either every file is taken or none is. The receipts are answered in
     * the order the files were sent, as `GET /v5/inbox/receipts/{id}` answers them, with text
     * recognition and the previews still to follow.
     *
     * ```json
     * {"files": [{"name": "bon.jpg", "contents": "/9j/4AAQSkZJRg..."}]}
     * ```
     *
     * The 422 answers to expect, by `details[].key`:
     *
     * - `is_missing`, `is_invalid` (`params.invalid`): no files, more than 10, a file without a name or
     * with one over 255 characters, or with contents that are not base64, are empty, are over 10 MB
     * or are not an image or PDF. `param` names the field, as `files[1].contents`.
     *
     * Required scope: `inbox:write`
     *
     * @param array<string, mixed> $data
     * @phpstan-param UploadsInput $data
     */
    public function uploadReceipts(array $data): Receipts
    {
        return $this->requestResource(
            Receipts::class,
            'POST',
            '/v5/inbox/receipts',
            body: $data,
        );
    }
}
