<?php

declare(strict_types=1);

namespace JCIT\jortt\endpoints;

use JCIT\jortt\exceptions\UnexpectedResponseException;
use JCIT\jortt\JorttApiClient;
use JCIT\jortt\Page;
use JCIT\jortt\resources\BaseResource;
use JCIT\jortt\resources\PageLinks;

abstract class BaseEndpoint
{
    public function __construct(
        protected readonly JorttApiClient $client,
    ) {
    }

    /**
     * @param array<string, int|string> $parameters
     */
    protected function path(string $path, array $parameters): string
    {
        foreach ($parameters as $name => $value) {
            // Otherwise the request would go to another endpoint
            if (in_array((string) $value, ['', '.', '..'], true)) {
                throw new \InvalidArgumentException("The {$name} is not valid.");
            }
            $path = str_replace("{{$name}}", rawurlencode((string) $value), $path);
        }

        return $path;
    }

    /**
     * @template T of BaseResource
     * @param class-string<T> $class
     * @param array<string, scalar|list<scalar>|null> $query
     * @return Page<T>
     */
    protected function requestPage(string $class, string $path, array $query = []): Page
    {
        $response = $this->client->request('GET', $path, $query);

        try {
            return new Page(
                $class::fromList($response['data'] ?? null),
                PageLinks::fromArray($response['_links'] ?? null),
                fn (int $page): Page => $this->requestPage($class, $path, ['page' => $page] + $query),
            );
        } catch (\TypeError $e) {
            throw new UnexpectedResponseException("Unexpected response to GET {$path}: {$e->getMessage()}", previous: $e);
        }
    }

    /**
     * @template T of BaseResource
     * @param class-string<T> $class
     * @param array<string, scalar|list<scalar>|null> $query
     * @param array<string, mixed>|null $body
     * @return T
     */
    protected function requestResource(
        string $class,
        string $method,
        string $path,
        array $query = [],
        ?array $body = null,
    ): BaseResource {
        $response = $this->client->request($method, $path, $query, $body);

        try {
            return $class::fromArray($response['data'] ?? null);
        } catch (\TypeError $e) {
            throw new UnexpectedResponseException("Unexpected response to {$method} {$path}: {$e->getMessage()}", previous: $e);
        }
    }
}
