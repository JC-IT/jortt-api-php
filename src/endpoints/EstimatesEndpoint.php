<?php

declare(strict_types=1);

namespace JCIT\jortt\endpoints;

use JCIT\jortt\Page;
use JCIT\jortt\resources\AttachmentDownload;
use JCIT\jortt\resources\Estimate;
use JCIT\jortt\resources\EstimateDownload;
use JCIT\jortt\resources\Invoice;
use JCIT\jortt\resources\LineItemSuggestionList;
use JCIT\jortt\resources\SendSettings;

/**
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 *
 * @see https://developer.jortt.nl/#tag-estimates
 *
 * @phpstan-type AttachmentInput array{
 *     id: string,
 *     name?: string|null,
 * }
 * @phpstan-type CreateAndSendEstimateInput array{
 *     customer_id: string,
 *     tradename_id?: string,
 *     valid_until?: string,
 *     net_amounts?: bool,
 *     introduction?: string,
 *     remarks?: string,
 *     reference?: string,
 *     line_items: list<EstimateLineItemInput>,
 *     discounts?: list<EstimateDiscountInput>,
 *     send_method: 'self'|'email',
 *     email_address_customer?: string,
 *     attachments?: list<AttachmentInput>,
 * }
 * @phpstan-type EstimateDiscountInput array{
 *     description: string,
 *     percentage: string,
 * }
 * @phpstan-type EstimateInput array{
 *     customer_id?: string,
 *     tradename_id?: string,
 *     valid_until?: string,
 *     net_amounts?: bool,
 *     introduction?: string,
 *     remarks?: string,
 *     reference?: string,
 *     line_items?: list<EstimateLineItemInput>,
 *     discounts?: list<EstimateDiscountInput>,
 * }
 * @phpstan-type EstimateLineItemInput array{
 *     description: string,
 *     quantity: string,
 *     amount: UnitPriceInput,
 *     vat: VatInput,
 * }
 * @phpstan-type RejectEstimateInput array{
 *     comment?: string,
 * }
 * @phpstan-type SendEstimateInput array{
 *     send_method: 'self'|'email',
 *     email_address_customer?: string,
 *     mail_subject?: string,
 *     mail_body?: string,
 *     send_copy_to_me?: bool,
 *     cc_addresses?: list<string>,
 *     attachments?: list<AttachmentInput>,
 * }
 * @phpstan-type UnitPriceInput array{
 *     value: string,
 *     currency: 'EUR',
 * }
 * @phpstan-type UpdateEstimateInput array{
 *     customer_id?: string|null,
 *     tradename_id?: string|null,
 *     valid_until?: string|null,
 *     net_amounts?: bool|null,
 *     introduction?: string|null,
 *     remarks?: string|null,
 *     reference?: string|null,
 *     line_items?: list<EstimateLineItemInput>,
 *     discounts?: list<EstimateDiscountInput>,
 * }
 * @phpstan-type VatInput array{
 *     value: string,
 *     category?: 'exempt'|'margin_goods_high'|'travel_services_high'|null,
 * }
 */
class EstimatesEndpoint extends BaseEndpoint
{
    /**
     * Accept an estimate.
     *
     * Marks the estimate as accepted by the customer. Fails with 422 `cannot_accept` while the
     * estimate was never sent, while an update after it was sent made it a draft (send it first,
     * then accept that version), or when it was already accepted or signed. `_links.accept` is
     * null in each of those states.
     *
     * Required scope: `invoicing:read`
     *
     * @param string $id Identifier of the estimate.
     */
    public function accept(string $id): Estimate
    {
        return $this->requestResource(
            Estimate::class,
            'POST',
            $this->path('/v5/estimates/{id}/accept', ['id' => $id]),
        );
    }

    /**
     * Copy an estimate.
     *
     * Creates a draft with the customer, lines, discounts and texts of the estimate. Fails
     * with 422 while the estimate has no customer.
     *
     * Required scope: `invoicing:write`
     *
     * @param string $id Identifier of the estimate to copy.
     */
    public function copy(string $id): Estimate
    {
        return $this->requestResource(
            Estimate::class,
            'POST',
            $this->path('/v5/estimates/{id}/copy', ['id' => $id]),
        );
    }

    /**
     * Create an estimate.
     *
     * Creates a draft estimate. Send it with `POST /v5/estimates/{id}/send`, or create and send
     * in one call with `POST /v5/estimates/send`.
     *
     * Required scope: `invoicing:write`
     *
     * @param array<string, mixed> $data
     * @phpstan-param EstimateInput $data
     */
    public function create(array $data = []): Estimate
    {
        return $this->requestResource(
            Estimate::class,
            'POST',
            '/v5/estimates',
            body: $data,
        );
    }

    /**
     * Create and send an estimate.
     *
     * Creates an estimate as `POST /v5/estimates` does and sends it right after, so it must
     * have a customer and at least one line; what else sending refuses is listed on
     * `POST /{id}/send`, and then nothing is created. Sending needs `invoicing:admin`.
     *
     * Required scope: `invoicing:admin`
     *
     * @param array<string, mixed> $data
     * @phpstan-param CreateAndSendEstimateInput $data
     */
    public function createAndSend(array $data): Estimate
    {
        return $this->requestResource(
            Estimate::class,
            'POST',
            '/v5/estimates/send',
            body: $data,
        );
    }

    /**
     * Delete an estimate.
     *
     * Deletes the estimate, whatever its status.
     *
     * Required scope: `invoicing:write`
     *
     * @param string $id Identifier of the estimate.
     */
    public function delete(string $id): void
    {
        $this->client->request(
            'DELETE',
            $this->path('/v5/estimates/{id}', ['id' => $id]),
        );
    }

    /**
     * Download the estimate PDF.
     *
     * A URL the PDF of a sent version can be downloaded from, valid for 10 minutes. The most
     * recent version unless `version` names another. Fails with 422 while the estimate was
     * never sent, or when no such version exists.
     *
     * Required scope: `invoicing:read`
     *
     * @param string $id Identifier of the estimate.
     * @param int|null $version Version to download. Defaults to the most recent one.
     */
    public function download(string $id, ?int $version = null): EstimateDownload
    {
        return $this->requestResource(
            EstimateDownload::class,
            'GET',
            $this->path('/v5/estimates/{id}/download', ['id' => $id]),
            query: [
                'version' => $version,
            ],
        );
    }

    /**
     * Download an attachment of the estimate.
     *
     * A URL a file sent along with the most recent version of the estimate can be downloaded
     * from, valid for 10 minutes, with the name and media type it downloads as. Follow
     * `_links.download` of an entry in the `attachments` of the estimate rather than building the
     * path. A file sent only with an earlier version is a 404.
     *
     * Required scope: `invoicing:read`
     *
     * @param string $id Identifier of the estimate.
     * @param string $attachmentId Identifier of the attachment, the `id` of an entry in `attachments`.
     */
    public function downloadAttachment(string $id, string $attachmentId): AttachmentDownload
    {
        return $this->requestResource(
            AttachmentDownload::class,
            'GET',
            $this->path('/v5/estimates/{id}/attachments/{attachment_id}/download', ['id' => $id, 'attachment_id' => $attachmentId]),
        );
    }

    /**
     * Get an estimate.
     *
     * Required scope: `invoicing:read`
     *
     * @param string $id Identifier of the estimate.
     */
    public function get(string $id): Estimate
    {
        return $this->requestResource(
            Estimate::class,
            'GET',
            $this->path('/v5/estimates/{id}', ['id' => $id]),
        );
    }

    /**
     * Suggest lines for an estimate.
     *
     * Searches your articles and recently invoiced lines for lines matching the query,
     * with their VAT percentage adjusted to what this estimate may carry. The estimate must
     * have a customer, since the valid percentages depend on who it is for.
     *
     * Required scope: `invoicing:write`
     *
     * @param string $id Identifier of the estimate.
     * @param string $query Text to search the articles and invoiced lines for.
     */
    public function getLineItemSuggestions(string $id, string $query): LineItemSuggestionList
    {
        return $this->requestResource(
            LineItemSuggestionList::class,
            'GET',
            $this->path('/v5/estimates/{id}/line_item_suggestions', ['id' => $id]),
            query: [
                'query' => $query,
            ],
        );
    }

    /**
     * Get the send settings of an estimate.
     *
     * What sending this estimate by email will use unless the send call overrides it: the
     * subject and body resolved from your email template, and the files it sends along.
     *
     * Required scope: `invoicing:admin`
     *
     * @param string $id Identifier of the estimate.
     */
    public function getSendSettings(string $id): SendSettings
    {
        return $this->requestResource(
            SendSettings::class,
            'GET',
            $this->path('/v5/estimates/{id}/send_settings', ['id' => $id]),
        );
    }

    /**
     * Create an invoice from an estimate.
     *
     * Creates a draft invoice with the customer, lines, discounts and reference of the
     * estimate, and marks the estimate as invoiced. The estimate need not have been sent.
     * Fails with 422 `already_invoiced` when it was already invoiced, and with
     * 422 `invalid_vat_percentages_for_invoice` when a line carries a VAT percentage an
     * invoice for the customer may not have today: change that line with `PUT /{id}` first.
     *
     * Required scope: `invoicing:write`
     *
     * @param string $id Identifier of the estimate.
     */
    public function invoice(string $id): Invoice
    {
        return $this->requestResource(
            Invoice::class,
            'POST',
            $this->path('/v5/estimates/{id}/invoice', ['id' => $id]),
        );
    }

    /**
     * List estimates.
     *
     * The estimates of the organization, the most recently sent or changed first.
     *
     * Required scope: `invoicing:read`
     *
     * @param string|null $query Text to search for in the estimate number, the reference, the remarks and the customer.
     * @param 'draft'|'sent'|'expired'|'invoiced'|null $estimateStatus Only estimates in this status. `expired` selects the ones past their `valid_until` that the customer did not respond to.
     * @param 'accepted'|'rejected'|'signed'|null $acceptanceStatus Only estimates the customer responded to this way. `accepted` includes the signed ones.
     * @param int|null $page Page to return, starting at 1.
     * @return Page<Estimate>
     */
    public function list(
        ?string $query = null,
        ?string $estimateStatus = null,
        ?string $acceptanceStatus = null,
        ?int $page = null,
    ): Page {
        return $this->requestPage(
            Estimate::class,
            '/v5/estimates',
            query: [
                'query' => $query,
                'estimate_status' => $estimateStatus,
                'acceptance_status' => $acceptanceStatus,
                'page' => $page,
            ],
        );
    }

    /**
     * Reject an estimate.
     *
     * Marks the estimate as rejected by the customer, with their reason if they gave one.
     * Fails with 422 `cannot_reject` while the estimate was never sent, while an update after it
     * was sent made it a draft (send it first, then reject that version), or when it was already
     * rejected or signed. `_links.reject` is null in each of those states.
     *
     * Required scope: `invoicing:write`
     *
     * @param string $id Identifier of the estimate.
     * @param array<string, mixed> $data
     * @phpstan-param RejectEstimateInput $data
     */
    public function reject(string $id, array $data = []): Estimate
    {
        return $this->requestResource(
            Estimate::class,
            'POST',
            $this->path('/v5/estimates/{id}/reject', ['id' => $id]),
            body: $data,
        );
    }

    /**
     * Send an estimate.
     *
     * Sends the estimate by the chosen method, assigning its number on the first send and
     * freezing a version with its PDF. Email details that are not given are taken from your
     * email template and from the customer.
     * Fails with 422 when the estimate is not a draft, when it lacks a customer or lines, when
     * the organization details on it are incomplete, or when what the method needs is
     * missing, such as a finance email address. A sent estimate is sent again as the next
     * version once an update changed its customer, tradename, reference, lines or discounts,
     * which makes it a draft.
     *
     * Required scope: `invoicing:admin`
     *
     * @param string $id Identifier of the estimate.
     * @param array<string, mixed> $data
     * @phpstan-param SendEstimateInput $data
     */
    public function send(string $id, array $data): Estimate
    {
        return $this->requestResource(
            Estimate::class,
            'POST',
            $this->path('/v5/estimates/{id}/send', ['id' => $id]),
            body: $data,
        );
    }

    /**
     * Update an estimate.
     *
     * Replaces the estimate with the one sent: a field left out is cleared or reset, as the
     * body describes, so send every field you mean to keep. Sending back what `GET` read changes
     * nothing, and leaves a sent estimate sent. Fails with 422 `not_editable` when the estimate
     * was accepted, signed or invoiced, and with 422 `blank` on `line_items` when it has lines
     * and the request has none.
     *
     * Required scope: `invoicing:write`
     *
     * @param string $id Identifier of the estimate.
     * @param array<string, mixed> $data
     * @phpstan-param UpdateEstimateInput $data
     */
    public function update(string $id, array $data = []): Estimate
    {
        return $this->requestResource(
            Estimate::class,
            'PUT',
            $this->path('/v5/estimates/{id}', ['id' => $id]),
            body: $data,
        );
    }
}
