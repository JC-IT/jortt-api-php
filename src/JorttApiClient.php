<?php

declare(strict_types=1);

namespace JCIT\jortt;

use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\RequestOptions;
use JCIT\jortt\auth\AccessTokenProviderInterface;
use JCIT\jortt\exceptions\ApiException;
use JCIT\jortt\exceptions\ConnectionException;
use JCIT\jortt\exceptions\UnexpectedResponseException;
use Psr\Http\Message\ResponseInterface;

/**
 * Client for v5 of the Jortt API.
 *
 * @see https://developer.jortt.nl
 */
class JorttApiClient extends Endpoints
{
    public const string BASE_URL = 'https://api.jortt.nl';
    public const int TIMEOUT = 30;

    private readonly ClientInterface $httpClient;

    /**
     * @param AccessTokenProviderInterface|string $accessToken A provider gets a new token when it expires, a string is used as is.
     * @param string|null $organizationId Only for credentials that do not belong to a single organization.
     * @param int $maxRetries How often a request is sent again when Jortt refuses it because of its rate limit.
     */
    public function __construct(
        #[\SensitiveParameter]
        private readonly AccessTokenProviderInterface|string $accessToken,
        ?ClientInterface $httpClient = null,
        private readonly ?string $organizationId = null,
        private readonly string $baseUrl = self::BASE_URL,
        private readonly int $maxRetries = 3,
    ) {
        $this->httpClient = $httpClient ?? new Client([RequestOptions::TIMEOUT => self::TIMEOUT]);
        parent::__construct($this);
    }

    /**
     * Send a request to any endpoint, every endpoint has its own method as well.
     *
     * @param string $path Including the version, i.e. `/v5/invoices`
     * @param array<string, scalar|list<scalar>|null> $query Null values are left out
     * @param array<string, mixed>|null $body
     * @return array<string, mixed> The decoded response, empty when the response has no content
     *
     * @throws ApiException When Jortt refuses the request
     * @throws ConnectionException When Jortt cannot be reached
     * @throws UnexpectedResponseException When the response is not valid JSON
     */
    public function request(string $method, string $path, array $query = [], ?array $body = null): array
    {
        $attempt = 0;
        do {
            $response = $this->send($method, $path . $this->buildQuery($query), $body);
            // The request has not been handled, so it is safe to send it again
            $retry = $response->getStatusCode() === 429 && $attempt < $this->maxRetries;
            if ($retry) {
                $this->wait(max(1, (int) $response->getHeaderLine('Retry-After'), 2 ** $attempt++));
            }
        } while ($retry);

        if ($response->getStatusCode() >= 400) {
            throw ApiException::fromResponse($response);
        }

        $content = (string) $response->getBody();
        if ($content === '') {
            return [];
        }

        $data = json_decode($content, true);
        if (!is_array($data)) {
            throw new UnexpectedResponseException("Jortt did not respond with valid JSON to {$method} {$path}.");
        }

        return $data;
    }

    /**
     * @param array<string, scalar|list<scalar>|null> $query
     */
    private function buildQuery(array $query): string
    {
        $parts = [];
        foreach ($query as $name => $value) {
            foreach (is_array($value) ? $value : [$value] as $item) {
                if (!is_null($item)) {
                    $item = is_bool($item) ? ($item ? 'true' : 'false') : (string) $item;
                    $parts[] = rawurlencode($name) . '=' . rawurlencode($item);
                }
            }
        }

        return $parts === [] ? '' : '?' . implode('&', $parts);
    }

    /**
     * @param array<string, mixed>|null $body
     */
    private function send(string $method, string $uri, ?array $body): ResponseInterface
    {
        $token = $this->accessToken instanceof AccessTokenProviderInterface
            ? $this->accessToken->getAccessToken()
            : $this->accessToken;

        $headers = [
            'Accept' => 'application/json',
            'Authorization' => "Bearer {$token}",
            'User-Agent' => 'jc-it/jortt-api-php',
        ];
        if (!is_null($this->organizationId)) {
            $headers['Organization-Id'] = $this->organizationId;
        }
        if (!is_null($body)) {
            $headers['Content-Type'] = 'application/json';
            // An empty array would be encoded as a list
            $body = json_encode($body === [] ? new \stdClass() : $body, JSON_THROW_ON_ERROR);
        }

        try {
            return $this->httpClient->send(
                new Request($method, rtrim($this->baseUrl, '/') . $uri, $headers, $body),
                [RequestOptions::HTTP_ERRORS => false],
            );
        } catch (GuzzleException $e) {
            throw new ConnectionException("Could not connect to Jortt: {$e->getMessage()}", previous: $e);
        }
    }

    protected function wait(int $seconds): void
    {
        sleep($seconds);
    }
}
