<?php

declare(strict_types=1);

namespace JCIT\jortt\endpoints;

use JCIT\jortt\resources\Organization;
use JCIT\jortt\resources\OrganizationList;

/**
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 *
 * @see https://developer.jortt.nl/#tag-organizations
 */
class OrganizationsEndpoint extends BaseEndpoint
{
    /**
     * Get the organization.
     *
     * The organization the request acts on. A client that sends an `Organization-Id` header
     * gets that organization; any other client gets the one its token was issued for.
     *
     * Required scope: `account:read` or `bookkeeping:read` or `hours_and_projects:read` or `inbox:read` or
     * `invoicing:read` or `payroll:read` or `workforce:read`
     */
    public function getCurrent(): Organization
    {
        return $this->requestResource(
            Organization::class,
            'GET',
            '/v5/organizations/me',
        );
    }

    /**
     * List the organizations to act on.
     *
     * Every organization the access token may act on. A client that registered itself names one
     * of them in the `Organization-Id` header of every other request; this is the one endpoint
     * that needs no such header, which is what makes the identifiers discoverable. Such a client
     * is not checked against the access to modules it was granted here, since that access is
     * granted per organization. For any other client the list holds the organizations the user of
     * its token belongs to.
     *
     * Required scope: `account:read` or `bookkeeping:read` or `hours_and_projects:read` or `inbox:read` or
     * `invoicing:read` or `payroll:read` or `workforce:read`
     */
    public function list(): OrganizationList
    {
        return $this->requestResource(
            OrganizationList::class,
            'GET',
            '/v5/organizations',
        );
    }
}
