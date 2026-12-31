<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * A related endpoint, as a HAL link object. `method` is only present when it is not `GET`, `type` only when the
 * endpoint does not answer with JSON.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
final readonly class Link extends BaseResource
{
    public function __construct(
        /**
         * Path of the endpoint, relative to the host.
         */
        public string $href,
        /**
         * What the endpoint is for, in a few words.
         */
        public string $title,
        /**
         * HTTP method to call it with, when it is not `GET`.
         *
         * @var 'POST'|'PUT'|'PATCH'|'DELETE'|null
         */
        public ?string $method,
        /**
         * Media type the endpoint answers with, when it is not `application/json`, such as `application/pdf`.
         */
        public ?string $type,
    ) {
    }

    public static function fromArray(array $data): static
    {
        return new self(
            href: $data['href'] ?? null,
            title: $data['title'] ?? null,
            method: $data['method'] ?? null,
            type: $data['type'] ?? null,
        );
    }
}
