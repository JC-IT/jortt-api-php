<?php

declare(strict_types=1);

namespace JCIT\jortt\auth;

use JCIT\jortt\JorttApiClient;
use League\OAuth2\Client\OptionProvider\HttpBasicAuthOptionProvider;
use League\OAuth2\Client\Provider\AbstractProvider;
use League\OAuth2\Client\Provider\Exception\IdentityProviderException;
use League\OAuth2\Client\Provider\GenericResourceOwner;
use League\OAuth2\Client\Provider\ResourceOwnerInterface;
use League\OAuth2\Client\Token\AccessToken;
use League\OAuth2\Client\Tool\BearerAuthorizationTrait;
use Psr\Http\Message\ResponseInterface;

/**
 * Jortt as provider for league/oauth2-client, the resource owner is the organization.
 *
 * @see https://developer.jortt.nl/#connecting
 */
class JorttProvider extends AbstractProvider
{
    use BearerAuthorizationTrait;

    protected string $appUrl = 'https://app.jortt.nl';
    protected string $apiUrl = JorttApiClient::BASE_URL;
    /** Set to `S256` to use PKCE, then the code of getPkceCode must be stored in the session and set after the redirect */
    protected ?string $pkceMethod = null;

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $collaborators
     */
    public function __construct(array $options = [], array $collaborators = [])
    {
        // Jortt requires the client id and secret in the Authorization header
        parent::__construct($options, $collaborators + ['optionProvider' => new HttpBasicAuthOptionProvider()]);
    }

    /**
     * @param array<mixed>|string $data
     */
    protected function checkResponse(ResponseInterface $response, $data): void
    {
        if ($response->getStatusCode() < 400) {
            return;
        }

        $error = is_array($data) ? ($data['error_description'] ?? $data['error']['message'] ?? $data['error'] ?? null) : null;
        throw new IdentityProviderException(
            is_string($error) ? $error : "status {$response->getStatusCode()} {$response->getReasonPhrase()}",
            $response->getStatusCode(),
            $data,
        );
    }

    /**
     * @param array<mixed> $response
     */
    protected function createResourceOwner(array $response, AccessToken $token): ResourceOwnerInterface
    {
        return new GenericResourceOwner($response['data'], 'id');
    }

    /**
     * @param array<string, mixed> $params
     */
    public function getBaseAccessTokenUrl(array $params): string
    {
        return "{$this->appUrl}/oauth-provider/oauth/token";
    }

    public function getBaseAuthorizationUrl(): string
    {
        return "{$this->appUrl}/oauth-provider/oauth/authorize";
    }

    /**
     * @return list<string>
     */
    protected function getDefaultScopes(): array
    {
        return [];
    }

    protected function getPkceMethod(): ?string
    {
        return $this->pkceMethod;
    }

    public function getResourceOwnerDetailsUrl(AccessToken $token): string
    {
        return "{$this->apiUrl}/v5/organizations/me";
    }

    protected function getScopeSeparator(): string
    {
        return ' ';
    }
}
