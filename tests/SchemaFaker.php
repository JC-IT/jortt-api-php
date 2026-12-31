<?php

declare(strict_types=1);

namespace JCIT\jortt\tests;

/**
 * Creates data for a schema of the specification: with every field, or with as few as possible and null where allowed.
 */
final readonly class SchemaFaker
{
    /**
     * @param array<string, array<string, mixed>> $schemas
     */
    public function __construct(private array $schemas)
    {
    }

    /**
     * @param array<string, mixed> $schema
     */
    public function fake(array $schema, bool $complete): mixed
    {
        if (isset($schema['$ref'])) {
            return $this->fake($this->schemas[basename($schema['$ref'])], $complete);
        }
        if (isset($schema['anyOf'])) {
            return $complete ? $this->fake($schema['anyOf'][0], $complete) : null;
        }

        $types = (array) $schema['type'];
        if (!$complete && in_array('null', $types, true)) {
            return null;
        }

        return match ($types[0]) {
            'array' => $complete ? [$this->fake($schema['items'], $complete)] : [],
            'boolean' => true,
            'integer' => max($schema['minimum'] ?? 1, 1),
            'object' => $this->object($schema, $complete),
            'string' => $schema['enum'][0] ?? $this->string($schema),
            default => throw new \UnexpectedValueException("Unknown type {$types[0]}."),
        };
    }

    /**
     * @param array<string, mixed> $schema
     * @return array<string, mixed>
     */
    private function object(array $schema, bool $complete): array
    {
        $required = $schema['required'] ?? [];
        $result = [];
        foreach ($schema['properties'] as $name => $property) {
            if ($complete || in_array($name, $required, true)) {
                $result[$name] = $this->fake($property, $complete);
            }
        }

        // Fields that are only required for certain values of other fields
        foreach ($schema['allOf'] ?? [] as $condition) {
            foreach ($condition['if']['properties'] as $name => $values) {
                if (!in_array($result[$name] ?? null, $values['enum'], true)) {
                    continue 2;
                }
            }
            foreach ($condition['then']['required'] as $name) {
                $result[$name] ??= $this->fake($schema['properties'][$name], $complete);
            }
        }

        return $result;
    }

    /**
     * @param array<string, mixed> $schema
     */
    private function string(array $schema): string
    {
        $pattern = $schema['pattern'] ?? '';
        $candidates = match ($schema['format'] ?? '') {
            'date' => ['2026-03-01'],
            'date-time' => ['2026-03-01T12:30:00+01:00'],
            'decimal' => ['1.25'],
            'uuid' => ['c4075eb6-2028-457e-817f-a6a8d4703fbb'],
            default => ['Text', 'NL', '1.25', 'info@example.com', '2026-03-01'],
        };
        foreach ($candidates as $candidate) {
            if ($pattern === '' || preg_match("~{$pattern}~", $candidate)) {
                return $candidate;
            }
        }

        throw new \UnexpectedValueException("There is no example for the pattern {$pattern}.");
    }
}
