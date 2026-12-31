<?php

declare(strict_types=1);

namespace JCIT\jortt\auth;

use League\OAuth2\Client\Token\AccessTokenInterface;

/**
 * For an application other administrations connect to, with the token of the authorization code grant.
 *
 * @see https://developer.jortt.nl/#authorization-code-grant-type
 */
class RefreshToken extends BaseAccessTokenProvider
{
    /**
     * @param \Closure(AccessTokenInterface): void $onRefresh Must store the new token, since it has a new refresh token
     */
    public function __construct(
        private readonly JorttProvider $provider,
        AccessTokenInterface $token,
        private readonly \Closure $onRefresh,
    ) {
        $this->token = $token;
    }

    protected function requestToken(): AccessTokenInterface
    {
        $token = $this->provider->getAccessToken('refresh_token', ['refresh_token' => (string) $this->token?->getRefreshToken()]);
        ($this->onRefresh)($token);

        return $token;
    }
}
