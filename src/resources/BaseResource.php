<?php

declare(strict_types=1);

namespace JCIT\jortt\resources;

/**
 * The properties have the names of the API. Fields that are not known by this version of the package are ignored.
 */
abstract readonly class BaseResource implements \JsonSerializable
{
    /**
     * @param array<string, mixed> $data
     */
    abstract public static function fromArray(array $data): static;

    /**
     * @param array<array<string, mixed>> $items
     * @return list<static>
     */
    public static function fromList(array $items): array
    {
        return array_map(static::fromArray(...), array_values($items));
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return get_object_vars($this);
    }
}
