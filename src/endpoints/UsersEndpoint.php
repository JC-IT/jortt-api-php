<?php

declare(strict_types=1);

namespace JCIT\jortt\endpoints;

use JCIT\jortt\resources\UserList;

/**
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 *
 * @see https://developer.jortt.nl/#tag-users
 */
class UsersEndpoint extends BaseEndpoint
{
    /**
     * List users.
     *
     * The users of the organization: its owners, members, accountants and clients connected over
     * MCP. Users of the API are left out, and a user whose access was taken away is no longer
     * listed, though what they did keeps their id, such as the `user_id` of a registration on a
     * project, which holds and takes the `id` of a user.
     *
     * Required scope: `account:read` or `hours_and_projects:read`
     */
    public function list(): UserList
    {
        return $this->requestResource(
            UserList::class,
            'GET',
            '/v5/users',
        );
    }
}
