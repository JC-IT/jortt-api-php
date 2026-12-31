<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The users of the organization.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class UserList extends BaseResource
{
    public function __construct(
        /**
         * Every user with access to the organization, API users left out, by name.
         *
         * @var list<User>
         */
        public array $users,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            users: User::fromList($data['users'] ?? null),
        );
    }
}
