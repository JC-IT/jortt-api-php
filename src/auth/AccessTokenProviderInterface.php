<?php

declare(strict_types=1);

namespace JCIT\jortt\auth;

use JCIT\jortt\exceptions\AuthenticationException;
use JCIT\jortt\exceptions\ConnectionException;

interface AccessTokenProviderInterface
{
    /**
     * Called for every request.
     *
     * @phpstan-impure
     *
     * @return string A token that is valid now
     *
     * @throws AuthenticationException
     * @throws ConnectionException
     */
    public function getAccessToken(): string;
}
