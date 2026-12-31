<?php

declare(strict_types=1);

namespace JCIT\jortt\endpoints;

use JCIT\jortt\resources\TradenameList;

/**
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 *
 * @see https://developer.jortt.nl/#tag-tradenames
 */
class TradenamesEndpoint extends BaseEndpoint
{
    /**
     * List tradenames.
     *
     * The names the organization trades under, by `company_name`: the organization itself, with its
     * own details, and every tradename that is not deleted. The `id` of one is what the
     * `tradename_id` of a customer, invoice or estimate takes.
     *
     * Required scope: `invoicing:write` or `account:write`
     */
    public function list(): TradenameList
    {
        return $this->requestResource(
            TradenameList::class,
            'GET',
            '/v5/tradenames',
        );
    }
}
