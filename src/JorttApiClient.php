<?php

namespace JCIT\jortt;

use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\RequestOptions;
use JCIT\jortt\endpoints\CustomerEndpoint;
use JCIT\jortt\endpoints\InvoiceEndpoint;
use JCIT\jortt\endpoints\LedgerAccountEndpoint;
use JCIT\jortt\exceptions\ApiException;
use Psr\Http\Message\ResponseInterface;

/**
 * Class JorttApiClient
 * @package JCIT\jortt
 */
class JorttApiClient
{
    /**
     * Endpoint of the remote API.
     */
    const API_ENDPOINT = 'https://api.jortt.nl';

    /**
     * Default response timeout (in seconds).
     */
    const TIMEOUT = 30;

    const HTTP_GET = 'GET';
    const HTTP_POST = 'POST';
    const HTTP_DELETE = 'DELETE';
    const HTTP_PATCH = 'PATCH';
    const HTTP_PUT = 'PUT';

    /**
     * @var string
     */
    protected $accessToken;

    /**
     * @var string
     */
    protected $apiEndpoint = self::API_ENDPOINT;

    /**
     * @var CustomerEndpoint
     */
    public $customers;

    /**
     * @var InvoiceEndpoint
     */
    public $invoices;

    /**
     * @var LedgerAccountEndpoint
     */
    public $ledgerAccounts;

    /**
     * @var ClientInterface
     */
    protected $httpClient;

    /**
     * @var Response
     */
    protected $lastResponse;

    /**
     * JorttApiClient constructor.
     * @param ClientInterface|null $httpClient
     */
    public function __construct(ClientInterface|null $httpClient = null)
    {
        $this->httpClient = $httpClient
            ? $httpClient
            : new Client([
                RequestOptions::TIMEOUT => self::TIMEOUT,
            ]);

        $this->initializeEndpoints();
    }

    protected function initializeEndpoints(): void
    {
        $this->customers = new CustomerEndpoint($this);
        $this->invoices = new InvoiceEndpoint($this);
        $this->ledgerAccounts = new LedgerAccountEndpoint($this);
    }

    /**
     * Parse the PSR-7 Response body
     *
     * @param ResponseInterface $response
     * @return \stdClass|null
     * @throws ApiException
     */
    private function parseResponseBody(ResponseInterface $response)
    {
        if ($response->getStatusCode() === 204) {
            return new \stdClass();
        }

        $body = (string) $response->getBody();
        if (empty($body)) {
            throw new ApiException("No response body found.");
        }

        $object = @json_decode($body);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new ApiException("Unable to decode Jortt response: '{$body}'.");
        }

        if ($response->getStatusCode() >= 400) {
            throw ApiException::createFromResponse($response);
        }

        return $object;
    }

    /**
     * @param $httpMethod
     * @param $apiMethod
     * @param null $httpBody
     * @return mixed
     * @throws ApiException
     */
    public function performHttpCall($httpMethod, $apiMethod, $httpBody = null)
    {
        $url = $this->apiEndpoint . "/" . $apiMethod;

        return $this->performHttpCallToFullUrl($httpMethod, $url, $httpBody);
    }

    /**
     * @param string $httpMethod
     * @param string $url
     * @param string|null $httpBody
     *
     * @return \stdClass|null
     * @throws ApiException
     */
    public function performHttpCallToFullUrl($httpMethod, $url, $httpBody = null)
    {
        if (empty($this->accessToken)) {
            throw new ApiException("You have not set an access token. Please use setAccessToken() to set the API key.");
        }

        $headers = [
            'Accept' => "application/json",
            'Authorization' => "Bearer {$this->accessToken}",
            'Content-Type' => "application/json",
        ];

        $request = new Request($httpMethod, $url, $headers, $httpBody);

        try {
            $response = $this->httpClient->send($request, ['http_errors' => false]);
            $this->lastResponse = $response;
        } catch (GuzzleException $e) {
            throw ApiException::createFromGuzzleException($e);
        }

        if (!$response) {
            throw new ApiException("Did not receive API response.");
        }

        return $this->parseResponseBody($response);
    }

    /**
     * @param string $accessToken
     * @return JorttApiClient $this
     */
    public function setAccessToken($accessToken)
    {
        $this->accessToken = $accessToken;
        return $this;
    }

    /**
     * @param string $apiEndpoint
     * @return $this
     */
    public function setApiEndpoint(string $apiEndpoint): JorttApiClient
    {
        $this->apiEndpoint = rtrim(trim($apiEndpoint), '/');
        return $this;
    }
}