<?php

declare(strict_types=1);

namespace JCIT\jortt\tests;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Psr\Http\Message\RequestInterface;

trait MockedClientTrait
{
    /** @var \ArrayObject<int, array{request: RequestInterface}> */
    private \ArrayObject $history;

    private function mockHttpClient(Response|\Throwable ...$responses): Client
    {
        $this->history = new \ArrayObject();
        $stack = HandlerStack::create(new MockHandler(array_values($responses)));
        // A reference to the property would lose its type
        $history = $this->history;
        $stack->push(Middleware::history($history));

        return new Client(['handler' => $stack]);
    }

    private function request(int $index = 0): RequestInterface
    {
        return $this->history[$index]['request'] ?? throw new \OutOfBoundsException("There is no request {$index}.");
    }

    /**
     * @param array<mixed> $data
     */
    private function response(array $data, int $status = 200): Response
    {
        return new Response($status, ['Content-Type' => 'application/json'], json_encode($data, JSON_THROW_ON_ERROR));
    }
}
