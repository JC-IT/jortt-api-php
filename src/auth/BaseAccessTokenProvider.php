<?php

declare(strict_types=1);

namespace JCIT\jortt\auth;

use GuzzleHttp\Exception\GuzzleException;
use JCIT\jortt\exceptions\AuthenticationException;
use JCIT\jortt\exceptions\ConnectionException;
use League\OAuth2\Client\Provider\Exception\IdentityProviderException;
use League\OAuth2\Client\Token\AccessTokenInterface;

/**
 * Keeps the token until it is about to expire.
 */
abstract class BaseAccessTokenProvider implements AccessTokenProviderInterface
{
    /** Seconds before it expires that a token is replaced, so it does not expire during the request */
    private const int EXPIRY_MARGIN = 60;

    protected ?AccessTokenInterface $token = null;

    public function getAccessToken(): string
    {
        $expires = $this->token?->getExpires();
        if (is_null($this->token) || (!is_null($expires) && $expires <= time() + self::EXPIRY_MARGIN)) {
            try {
                $this->token = $this->requestToken();
            } catch (IdentityProviderException | \UnexpectedValueException $e) {
                throw new AuthenticationException("Jortt did not give an access token: {$e->getMessage()}", previous: $e);
            } catch (GuzzleException $e) {
                throw new ConnectionException("Could not connect to Jortt: {$e->getMessage()}", previous: $e);
            }
        }

        return $this->token->getToken();
    }

    /**
     * @throws GuzzleException
     * @throws IdentityProviderException
     */
    abstract protected function requestToken(): AccessTokenInterface;
}
