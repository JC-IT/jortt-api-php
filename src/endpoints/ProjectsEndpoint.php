<?php

declare(strict_types=1);

namespace JCIT\jortt\endpoints;

use JCIT\jortt\Page;
use JCIT\jortt\resources\Invoice;
use JCIT\jortt\resources\Project;
use JCIT\jortt\resources\ProjectLineItem;
use JCIT\jortt\resources\ProjectLineItemsSummaryList;

/**
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 *
 * @see https://developer.jortt.nl/#tag-projects
 *
 * @phpstan-type InvoiceProjectInput array{
 *     line_item_ids: list<int>,
 *     days?: list<string>,
 *     months?: list<string>,
 * }
 * @phpstan-type ProjectInput array{
 *     name: string,
 *     description?: string|null,
 *     reference?: string|null,
 *     customer_id?: string,
 *     is_internal?: bool,
 *     default_registration_description?: string|null,
 *     default_hourly_rate?: UnitPriceInput|null,
 * }
 * @phpstan-type ProjectLineItemInput array{
 *     description: string,
 *     date: string,
 *     line_item_type: 'time_registration'|'cost',
 *     status: 'concept'|'billable'|'invoiced'|'nonbillable',
 *     amount?: UnitPriceInput|null,
 *     minutes?: int|null,
 *     quantity?: string|null,
 *     user_id?: string|null,
 * }
 * @phpstan-type UnitPriceInput array{
 *     value: string,
 *     currency: 'EUR',
 * }
 */
class ProjectsEndpoint extends BaseEndpoint
{
    /**
     * Create a project.
     *
     * Creates a project and answers with it, as `GET /v5/projects/{id}` does. The request body
     * lists what is refused with 422 and how to fix it.
     *
     * Required scope: `hours_and_projects:admin`
     *
     * @param array<string, mixed> $data
     * @phpstan-param ProjectInput $data
     */
    public function create(array $data): Project
    {
        return $this->requestResource(
            Project::class,
            'POST',
            '/v5/projects',
            body: $data,
        );
    }

    /**
     * Add a registration to a project.
     *
     * Adds a time registration or a cost to the project and answers with it, its `id`
     * included. The request body says which fields each type takes, with an example of each.
     *
     * Required scope: `hours_and_projects:write`
     *
     * @param string $id Identifier of the project.
     * @param array<string, mixed> $data
     * @phpstan-param ProjectLineItemInput $data
     */
    public function createLineItem(string $id, array $data): ProjectLineItem
    {
        return $this->requestResource(
            ProjectLineItem::class,
            'POST',
            $this->path('/v5/projects/{id}/line_items', ['id' => $id]),
            body: $data,
        );
    }

    /**
     * Delete a project.
     *
     * Deletes the project with every registration on it. Invoices made from it stay.
     *
     * Required scope: `hours_and_projects:admin`
     *
     * @param string $id Identifier of the project.
     */
    public function delete(string $id): void
    {
        $this->client->request(
            'DELETE',
            $this->path('/v5/projects/{id}', ['id' => $id]),
        );
    }

    /**
     * Delete a registration of a project.
     *
     * Required scope: `hours_and_projects:write`
     *
     * @param string $id Identifier of the project.
     * @param int $lineItemId Identifier of the registration within the project.
     */
    public function deleteLineItem(string $id, int $lineItemId): void
    {
        $this->client->request(
            'DELETE',
            $this->path('/v5/projects/{id}/line_items/{line_item_id}', ['id' => $id, 'line_item_id' => $lineItemId]),
        );
    }

    /**
     * Get a project.
     *
     * Required scope: `hours_and_projects:read`
     *
     * @param string $id Identifier of the project.
     */
    public function get(string $id): Project
    {
        return $this->requestResource(
            Project::class,
            'GET',
            $this->path('/v5/projects/{id}', ['id' => $id]),
        );
    }

    /**
     * Get a registration of a project.
     *
     * Required scope: `hours_and_projects:read`
     *
     * @param string $id Identifier of the project.
     * @param int $lineItemId Identifier of the registration within the project.
     */
    public function getLineItem(string $id, int $lineItemId): ProjectLineItem
    {
        return $this->requestResource(
            ProjectLineItem::class,
            'GET',
            $this->path('/v5/projects/{id}/line_items/{line_item_id}', ['id' => $id, 'line_item_id' => $lineItemId]),
        );
    }

    /**
     * Summarize the registrations of a project.
     *
     * The registrations of the project added up per period, the most recent period first,
     * with what is still to be invoiced set apart. Periods without registrations are left out.
     *
     * Required scope: `hours_and_projects:read`
     *
     * @param string $id Identifier of the project.
     * @param 'year'|'month'|'day'|null $period Length of the periods to add up by. Defaults to `month`.
     * @param string|null $startDate Only registrations on or after this date.
     * @param string|null $endDate Only registrations on or before this date.
     */
    public function getLineItemsSummary(
        string $id,
        ?string $period = null,
        ?string $startDate = null,
        ?string $endDate = null,
    ): ProjectLineItemsSummaryList {
        return $this->requestResource(
            ProjectLineItemsSummaryList::class,
            'GET',
            $this->path('/v5/projects/{id}/line_items/summary', ['id' => $id]),
            query: [
                'period' => $period,
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
        );
    }

    /**
     * Invoice registrations of a project.
     *
     * Creates a draft invoice for the customer of the project with the registrations named,
     * plus every `billable` registration on the days and in the months given, and answers with
     * it, as `GET /v5/invoices/{id}` does. Each registration becomes one invoice line: a time
     * registration as its minutes in hours at its hourly rate, a cost as its quantity at its
     * price, the prices excl. VAT, described by the registration's description and date. The
     * invoice carries the project's `reference` and labels, and its delivery period is the
     * date of the latest registration on it. The registrations become `invoiced`, linked to
     * the invoice; deleting the draft invoice makes them `billable` again. The draft is changed
     * and sent through its own `_links`, which need the invoicing scopes; the invoice it has just
     * created is answered here without them.
     *
     * Refused with 422:
     * - `line_item_not_billable` when a registration named is not
     * `billable`: list the billable ones with `GET /v5/projects/{id}/line_items?status=billable`;
     * - `line_item_does_not_exist` when a registration named is not on the project;
     * - `cannot_invoice_internal_project` for an internal project;
     * - `reference_too_long` when the project's `reference` is longer than 200
     * characters: shorten it with `PUT /v5/projects/{id}`.
     *
     * Required scope: `hours_and_projects:admin`
     *
     * @param string $id Identifier of the project.
     * @param array<string, mixed> $data
     * @phpstan-param InvoiceProjectInput $data
     */
    public function invoice(string $id, array $data): Invoice
    {
        return $this->requestResource(
            Invoice::class,
            'POST',
            $this->path('/v5/projects/{id}/invoice', ['id' => $id]),
            body: $data,
        );
    }

    /**
     * List projects.
     *
     * The projects of the organization, archived ones included, by name.
     *
     * Required scope: `hours_and_projects:read`
     *
     * @param bool|null $archived True lists only the archived projects, false only the ones that are not archived. Left out, both are listed.
     * @param int|null $page Page to return, starting at 1.
     * @return Page<Project>
     */
    public function list(?bool $archived = null, ?int $page = null): Page
    {
        return $this->requestPage(
            Project::class,
            '/v5/projects',
            query: [
                'archived' => $archived,
                'page' => $page,
            ],
        );
    }

    /**
     * List the registrations of a project.
     *
     * The registrations of the project, the most recent date first. A page holds every
     * registration of the dates on it, so a page can run over a hundred registrations and
     * a date is never split over two pages.
     *
     * Required scope: `hours_and_projects:read`
     *
     * @param string $id Identifier of the project.
     * @param string|null $startDate Only registrations on or after this date.
     * @param string|null $endDate Only registrations on or before this date.
     * @param 'concept'|'billable'|'invoiced'|'nonbillable'|null $status Only registrations in this status.
     * @param int|null $page Page to return, starting at 1.
     * @return Page<ProjectLineItem>
     */
    public function listLineItems(
        string $id,
        ?string $startDate = null,
        ?string $endDate = null,
        ?string $status = null,
        ?int $page = null,
    ): Page {
        return $this->requestPage(
            ProjectLineItem::class,
            $this->path('/v5/projects/{id}/line_items', ['id' => $id]),
            query: [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'status' => $status,
                'page' => $page,
            ],
        );
    }

    /**
     * Replace a project.
     *
     * Replaces the project with the state sent: a field left out is cleared, as it would be
     * left empty on create, so send every field the project should keep. A field is required
     * exactly when it is on create. The registrations on the project are left alone; they have
     * their own endpoints. Fails with 422 as creating does.
     *
     * Required scope: `hours_and_projects:admin`
     *
     * @param string $id Identifier of the project.
     * @param array<string, mixed> $data
     * @phpstan-param ProjectInput $data
     */
    public function update(string $id, array $data): Project
    {
        return $this->requestResource(
            Project::class,
            'PUT',
            $this->path('/v5/projects/{id}', ['id' => $id]),
            body: $data,
        );
    }

    /**
     * Replace a registration of a project.
     *
     * Replaces the registration with the state sent: a field left out is cleared, and
     * `user_id` left out becomes the user of the token, as on create. So send every field the
     * registration should keep, `user_id` included. A field is required exactly when it is on
     * create. A registration on an invoice stays on it and must be sent with status `invoiced`;
     * the `status` field lists the 422s.
     *
     * Required scope: `hours_and_projects:write`
     *
     * @param string $id Identifier of the project.
     * @param int $lineItemId Identifier of the registration within the project.
     * @param array<string, mixed> $data
     * @phpstan-param ProjectLineItemInput $data
     */
    public function updateLineItem(string $id, int $lineItemId, array $data): ProjectLineItem
    {
        return $this->requestResource(
            ProjectLineItem::class,
            'PUT',
            $this->path('/v5/projects/{id}/line_items/{line_item_id}', ['id' => $id, 'line_item_id' => $lineItemId]),
            body: $data,
        );
    }
}
