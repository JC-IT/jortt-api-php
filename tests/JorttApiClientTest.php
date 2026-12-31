<?php

declare(strict_types=1);

namespace JCIT\jortt\tests;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use JCIT\jortt\auth\AccessTokenProviderInterface;
use JCIT\jortt\exceptions\ApiException;
use JCIT\jortt\exceptions\ConnectionException;
use JCIT\jortt\exceptions\UnexpectedResponseException;
use JCIT\jortt\JorttApiClient;
use JCIT\jortt\resources\PageLinks;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

class JorttApiClientTest extends TestCase
{
    use MockedClientTrait;

    /** @var array<string, mixed> */
    private const array LABEL = ['id' => '1', 'description' => 'Label', 'category' => 'user'];

    /**
     * Keeps the seconds instead of waiting
     */
    private function createClient(Client $httpClient, int $maxRetries = 3): JorttApiClient
    {
        return new class ('token', $httpClient, maxRetries: $maxRetries) extends JorttApiClient {
            /** @var list<int> */
            public array $waits = [];

            protected function wait(int $seconds): void
            {
                $this->waits[] = $seconds;
            }
        };
    }

    public function testHeaders(): void
    {
        $client = new JorttApiClient('token', $this->mockHttpClient($this->response([]), $this->response([])));
        $client->request('GET', '/v5/labels');
        $this->assertSame('https://api.jortt.nl/v5/labels', (string) $this->request()->getUri());
        $this->assertSame('Bearer token', $this->request()->getHeaderLine('Authorization'));
        $this->assertSame('application/json', $this->request()->getHeaderLine('Accept'));
        $this->assertFalse($this->request()->hasHeader('Content-Type'));
        $this->assertFalse($this->request()->hasHeader('Organization-Id'));

        $client->request('POST', '/v5/labels', body: []);
        $this->assertSame('application/json', $this->request(1)->getHeaderLine('Content-Type'));
        $this->assertSame('{}', (string) $this->request(1)->getBody());
    }

    public function testOrganizationAndBaseUrl(): void
    {
        $client = new JorttApiClient(
            'token',
            $this->mockHttpClient($this->response([])),
            organizationId: 'organization',
            baseUrl: 'https://example.com/',
        );
        $client->request('GET', '/v5/labels');
        $this->assertSame('https://example.com/v5/labels', (string) $this->request()->getUri());
        $this->assertSame('organization', $this->request()->getHeaderLine('Organization-Id'));
    }

    public function testQuery(): void
    {
        $client = new JorttApiClient('token', $this->mockHttpClient($this->response([])));
        $client->request('GET', '/v5/x', ['a' => 'b&c d', 'none' => null, 'yes' => true, 'no' => false, 'n' => 0, 'list[]' => ['1', '2']]);
        $this->assertSame('a=b%26c%20d&yes=true&no=false&n=0&list%5B%5D=1&list%5B%5D=2', $this->request()->getUri()->getQuery());
    }

    public function testRequestsTokenForEveryRequest(): void
    {
        $provider = $this->createMock(AccessTokenProviderInterface::class);
        $provider->expects($this->exactly(2))->method('getAccessToken')->willReturn('first', 'second');
        $client = new JorttApiClient($provider, $this->mockHttpClient($this->response([]), $this->response([])));
        $client->request('GET', '/v5/labels');
        $client->request('GET', '/v5/labels');
        $this->assertSame('Bearer first', $this->request()->getHeaderLine('Authorization'));
        $this->assertSame('Bearer second', $this->request(1)->getHeaderLine('Authorization'));
    }

    public function testIdIsEncoded(): void
    {
        $client = new JorttApiClient('token', $this->mockHttpClient(new Response(204)));
        $client->invoices->delete('../customers/1?x=');
        $this->assertSame('/v5/invoices/..%2Fcustomers%2F1%3Fx%3D', $this->request()->getUri()->getPath());
    }

    #[TestWith([''])]
    #[TestWith(['.'])]
    #[TestWith(['..'])]
    public function testInvalidId(string $id): void
    {
        $client = new JorttApiClient('token', $this->mockHttpClient());
        $this->expectException(\InvalidArgumentException::class);
        $client->invoices->get($id);
    }

    public function testApiException(): void
    {
        $client = new JorttApiClient('token', $this->mockHttpClient($this->response(['error' => [
            'code' => 422,
            'key' => 'params.invalid',
            'message' => 'The parameters are invalid',
            'details' => [
                ['key' => 'is_missing', 'message' => 'is missing', 'param' => 'customer_id'],
                ['key' => 'already_sent', 'message' => 'has been sent', 'param' => null],
            ],
        ]], 422)));

        try {
            $client->invoices->create();
            $this->fail('An exception must be thrown.');
        } catch (ApiException $e) {
            $this->assertSame(422, $e->getCode());
            $this->assertSame('params.invalid', $e->errorKey);
            $this->assertSame('customer_id', $e->details[0]->param);
            $this->assertTrue($e->hasDetail('already_sent'));
            $this->assertFalse($e->hasDetail('no_pdf'));
            $this->assertSame(implode(PHP_EOL, [
                'The parameters are invalid (params.invalid)',
                '- customer_id: is missing (is_missing)',
                '- has been sent (already_sent)',
            ]), $e->getMessage());
        }
    }

    #[TestWith([''])]
    #[TestWith(['<html>Bad gateway</html>'])]
    #[TestWith(['{"message": "Bad gateway"}'])]
    #[TestWith(['{"error": "Bad gateway"}'])]
    public function testApiExceptionWithUnknownFormat(string $body): void
    {
        $client = new JorttApiClient('token', $this->mockHttpClient(new Response(502, [], $body)));
        try {
            $client->labels->list();
            $this->fail('An exception must be thrown.');
        } catch (ApiException $e) {
            $this->assertSame(502, $e->getCode());
            $this->assertNull($e->errorKey);
            $this->assertSame([], $e->details);
            $this->assertSame('Jortt responded with status 502 Bad Gateway', $e->getMessage());
        }
    }

    public function testConnectionException(): void
    {
        $exception = new ConnectException('Timeout', new Request('GET', '/'));
        $client = new JorttApiClient('token', $this->mockHttpClient($exception));
        $this->expectExceptionObject(new ConnectionException('Could not connect to Jortt: Timeout'));
        $client->labels->list();
    }

    public function testInvalidJson(): void
    {
        $client = new JorttApiClient('token', $this->mockHttpClient(new Response(200, [], '<html>')));
        $this->expectException(UnexpectedResponseException::class);
        $client->labels->list();
    }

    #[TestWith([['data' => []]])]
    #[TestWith([['data' => ['id' => 1]]])]
    #[TestWith([['other' => []]])]
    public function testUnexpectedResource(mixed $response): void
    {
        $client = new JorttApiClient('token', $this->mockHttpClient($this->response($response)));
        $this->expectException(UnexpectedResponseException::class);
        $this->expectExceptionMessage('Unexpected response to GET /v5/customers/1');
        $client->customers->get('1');
    }

    #[TestWith([['data' => []]])]
    #[TestWith([['_links' => ['previous' => 0, 'self' => 1, 'next' => 0]]])]
    public function testUnexpectedPage(mixed $response): void
    {
        $client = new JorttApiClient('token', $this->mockHttpClient($this->response($response)));
        $this->expectException(UnexpectedResponseException::class);
        $this->expectExceptionMessage('Unexpected response to GET /v5/customers');
        $client->customers->list();
    }

    public function testUnknownFieldIsIgnored(): void
    {
        $response = ['data' => ['previous' => 0, 'self' => 1, 'next' => 0, 'new' => 'field']];
        $this->assertSame(1, PageLinks::fromArray($response['data'])->self);
    }

    public function testRetriesWhenThrottled(): void
    {
        $client = $this->createClient($this->mockHttpClient(
            new Response(429),
            new Response(429, ['Retry-After' => '10']),
            $this->response(['data' => 'ok']),
        ));
        $this->assertSame(['data' => 'ok'], $client->request('POST', '/v5/labels', body: self::LABEL));
        $this->assertCount(3, $this->history);
        $this->assertSame((string) $this->request()->getBody(), (string) $this->request(2)->getBody());
        $this->assertSame([1, 10], $client->waits ?? null);
    }

    public function testStopsRetrying(): void
    {
        $client = $this->createClient($this->mockHttpClient(new Response(429), new Response(429)), maxRetries: 1);
        try {
            $client->request('GET', '/v5/labels');
            $this->fail('An exception must be thrown.');
        } catch (ApiException $e) {
            $this->assertSame(429, $e->getCode());
        }
        $this->assertCount(2, $this->history);
    }

    /**
     * The request may have been handled, so it could create something twice
     */
    public function testDoesNotRetryServerError(): void
    {
        $client = $this->createClient($this->mockHttpClient(new Response(503)));
        try {
            $client->request('POST', '/v5/invoices', body: []);
            $this->fail('An exception must be thrown.');
        } catch (ApiException) {
        }
        $this->assertCount(1, $this->history);
    }

    public function testWaits(): void
    {
        $client = new JorttApiClient('token', $this->mockHttpClient(new Response(429), $this->response([])));
        $start = hrtime(true);
        $client->request('GET', '/v5/labels');
        $this->assertGreaterThanOrEqual(1, (hrtime(true) - $start) / 1e9);
    }

    public function testDefaultHttpClient(): void
    {
        $this->expectException(ConnectionException::class);
        // Nothing listens on this port
        (new JorttApiClient('token', baseUrl: 'http://127.0.0.1:1'))->request('GET', '/v5/labels');
    }
}
