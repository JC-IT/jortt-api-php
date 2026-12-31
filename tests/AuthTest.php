<?php

declare(strict_types=1);

namespace JCIT\jortt\tests;

use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use JCIT\jortt\auth\ClientCredentials;
use JCIT\jortt\auth\JorttProvider;
use JCIT\jortt\auth\RefreshToken;
use JCIT\jortt\auth\Scope;
use JCIT\jortt\exceptions\AuthenticationException;
use JCIT\jortt\exceptions\ConnectionException;
use League\OAuth2\Client\Token\AccessToken;
use League\OAuth2\Client\Token\AccessTokenInterface;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

class AuthTest extends TestCase
{
    use MockedClientTrait;

    /**
     * @param array<string, mixed> $options
     */
    private function createProvider(array $options = [], Response|\Throwable ...$responses): JorttProvider
    {
        return new JorttProvider(
            ['clientId' => 'id', 'clientSecret' => 'secret', 'redirectUri' => 'https://example.com'] + $options,
            ['httpClient' => $this->mockHttpClient(...$responses)],
        );
    }

    private function token(string $token, int $expiresIn = 7200): Response
    {
        return $this->response(['access_token' => $token, 'expires_in' => $expiresIn, 'refresh_token' => "refresh-{$token}"]);
    }

    public function testClientCredentials(): void
    {
        $provider = $this->createProvider([], $this->token('first', 61), $this->token('second'), $this->token('third'));
        $credentials = new ClientCredentials('id', 'secret', [Scope::InvoicingRead, Scope::BookkeepingRead], $provider);

        $this->assertSame('first', $credentials->getAccessToken());
        $this->assertSame('https://app.jortt.nl/oauth-provider/oauth/token', (string) $this->request()->getUri());
        $this->assertSame('Basic ' . base64_encode('id:secret'), $this->request()->getHeaderLine('Authorization'));
        parse_str((string) $this->request()->getBody(), $body);
        $this->assertSame('client_credentials', $body['grant_type']);
        $this->assertSame('invoicing:read bookkeeping:read', $body['scope']);
        $this->assertArrayNotHasKey('client_secret', $body);

        // The first one expires within the margin, the second one is kept
        sleep(1);
        $this->assertSame('second', $credentials->getAccessToken());
        $this->assertSame('second', $credentials->getAccessToken());
        $this->assertCount(2, $this->history);
    }

    public function testDefaultProvider(): void
    {
        $credentials = new ClientCredentials('id', 'secret', []);
        $provider = (new \ReflectionProperty($credentials, 'provider'))->getValue($credentials);
        $this->assertInstanceOf(JorttProvider::class, $provider);
        parse_str((string) parse_url($provider->getAuthorizationUrl(), PHP_URL_QUERY), $query);
        $this->assertSame('id', $query['client_id']);
    }

    public function testRefreshToken(): void
    {
        $stored = [];
        $token = new RefreshToken(
            $this->createProvider([], $this->token('second')),
            new AccessToken(['access_token' => 'first', 'expires' => time() + 30, 'refresh_token' => 'refresh-first']),
            function (AccessTokenInterface $token) use (&$stored): void {
                $stored[] = $token->getRefreshToken();
            },
        );

        $this->assertSame('second', $token->getAccessToken());
        $this->assertSame('second', $token->getAccessToken());
        $this->assertSame(['refresh-second'], $stored);
        parse_str((string) $this->request()->getBody(), $body);
        $this->assertSame('refresh_token', $body['grant_type']);
        $this->assertSame('refresh-first', $body['refresh_token']);
    }

    public function testValidTokenIsNotRefreshed(): void
    {
        $token = new RefreshToken(
            $this->createProvider(),
            new AccessToken(['access_token' => 'first', 'expires' => time() + 3600]),
            fn () => $this->fail('The token must not be refreshed.'),
        );
        $this->assertSame('first', $token->getAccessToken());
    }

    #[TestWith(['{"error": "invalid_client", "error_description": "Unknown client"}', 401, 'Unknown client'])]
    #[TestWith(['{"error": "invalid_scope"}', 400, 'invalid_scope'])]
    #[TestWith(['{"error": {"message": "Blocked"}}', 403, 'Blocked'])]
    #[TestWith(['{"error": {"key": "x"}}', 403, 'status 403 Forbidden'])]
    #[TestWith(['<html>', 200, 'Invalid response received from Authorization Server. Expected JSON.'])]
    public function testAuthenticationException(string $body, int $status, string $message): void
    {
        $provider = $this->createProvider([], new Response($status, [], $body));
        $this->expectExceptionObject(new AuthenticationException("Jortt did not give an access token: {$message}"));
        (new ClientCredentials('id', 'secret', [], $provider))->getAccessToken();
    }

    public function testConnectionException(): void
    {
        $provider = $this->createProvider([], new ConnectException('Timeout', new Request('POST', '/')));
        $this->expectExceptionObject(new ConnectionException('Could not connect to Jortt: Timeout'));
        (new ClientCredentials('id', 'secret', [], $provider))->getAccessToken();
    }

    public function testAuthorizationCode(): void
    {
        $provider = $this->createProvider(
            ['pkceMethod' => 'S256'],
            $this->token('token'),
            $this->response(['data' => ['id' => 'organization', 'company_name' => 'Example']]),
        );
        $url = $provider->getAuthorizationUrl(['scope' => Scope::toString([Scope::InvoicingRead, Scope::InvoicingWrite])]);
        $this->assertStringStartsWith('https://app.jortt.nl/oauth-provider/oauth/authorize?', $url);
        parse_str((string) parse_url($url, PHP_URL_QUERY), $query);
        $this->assertSame('invoicing:read invoicing:write', $query['scope']);
        $this->assertSame('S256', $query['code_challenge_method']);
        $this->assertSame($provider->getState(), $query['state']);

        $token = $provider->getAccessToken('authorization_code', ['code' => 'code']);
        parse_str((string) $this->request()->getBody(), $body);
        $this->assertSame($provider->getPkceCode(), $body['code_verifier']);

        $this->assertInstanceOf(AccessToken::class, $token);
        $owner = $provider->getResourceOwner($token);
        $this->assertSame('organization', $owner->getId());
        $this->assertSame('https://api.jortt.nl/v5/organizations/me', (string) $this->request(1)->getUri());
        $this->assertSame('Bearer token', $this->request(1)->getHeaderLine('Authorization'));
    }
}
