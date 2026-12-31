<?php

declare(strict_types=1);

namespace JCIT\jortt\auth;

use League\OAuth2\Client\Token\AccessTokenInterface;

/**
 * For an application of your own administration.
 *
 * @see https://developer.jortt.nl/#client-credentials-grant-type
 */
class ClientCredentials extends BaseAccessTokenProvider
{
    private readonly JorttProvider $provider;

    /**
     * @param list<Scope> $scopes The scopes registered for the application, or fewer
     */
    public function __construct(
        string $clientId,
        #[\SensitiveParameter]
        string $clientSecret,
        private readonly array $scopes,
        ?JorttProvider $provider = null,
    ) {
        $this->provider = $provider ?? new JorttProvider(['clientId' => $clientId, 'clientSecret' => $clientSecret]);
    }

    protected function requestToken(): AccessTokenInterface
    {
        return $this->provider->getAccessToken('client_credentials', ['scope' => Scope::toString($this->scopes)]);
    }
}
