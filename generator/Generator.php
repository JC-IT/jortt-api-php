<?php

declare(strict_types=1);

namespace JCIT\jortt\generator;

/**
 * Generates the endpoints and resources from the OpenAPI specification of Jortt. Throws on anything it does not know, so a
 * change of the format of the specification cannot silently result in wrong code.
 */
final readonly class Generator
{
    public const string MARKER = 'Generated from the specification of Jortt, run `composer generate` instead of changing this file.';
    private const int WIDTH = 120;

    /** @var array<string, mixed> */
    private array $specification;

    public function __construct(string $specification)
    {
        $this->specification = json_decode($specification, true, flags: JSON_THROW_ON_ERROR);
    }

    /**
     * @param array<string, mixed> $schema
     */
    private function arrayShape(array $schema): string
    {
        $type = $this->unwrap($schema);
        $shape = match (true) {
            isset($type['$ref']) => $this->className(Operation::reference($type)),
            $type['type'] === 'array' => "list<{$this->arrayShape($type['items'])}>",
            isset($type['enum']) => implode('|', array_map(
                fn (int|string $value): string => var_export($value, true),
                array_filter($type['enum'], fn (int|string|null $value): bool => !is_null($value)),
            )),
            default => $this->scalar($type['type']),
        };

        return $shape . ($type['nullable'] ? '|null' : '');
    }

    private function className(string $schema): string
    {
        return (string) preg_replace('/V\d+$/', '', $schema);
    }

    /**
     * @param list<string> $lines
     */
    private function doc(array $lines, int $indent = 0): string
    {
        $result = [];
        foreach ($lines as $line) {
            $line = str_replace('*/', '* /', $line);
            $isTag = str_starts_with($line, '@');
            foreach ($isTag ? [$line] : explode("\n", $line) as $part) {
                $part = $isTag ? $part : wordwrap((string) preg_replace('/[ \t]+/', ' ', trim($part)), self::WIDTH - $indent - 3);
                array_push($result, ...explode("\n", $part));
            }
        }
        $prefix = str_repeat(' ', $indent);

        return $prefix . "/**\n"
            . implode('', array_map(fn (string $line): string => rtrim("{$prefix} * {$line}") . "\n", $result))
            . $prefix . " */\n";
    }

    /**
     * @param list<Operation> $operations
     */
    private function endpoint(string $tag, array $operations): string
    {
        $methods = [];
        $uses = [];
        $inputs = [];
        foreach ($operations as $operation) {
            $name = $operation->methodName();
            if (isset($methods[$name])) {
                throw new \UnexpectedValueException("The endpoint {$tag} has more than one method {$name}.");
            }
            $methods[$name] = $this->method($name, $operation);
            if ($operation->output) {
                $uses["JCIT\\jortt\\resources\\{$this->className($operation->output)}"] = true;
            }
            if ($operation->isPage) {
                $uses['JCIT\jortt\Page'] = true;
            }
            if ($operation->input) {
                $inputs += $this->inputs($operation->input);
            }
        }
        ksort($methods);
        ksort($inputs);
        $uses = array_keys($uses);
        sort($uses);

        $doc = [self::MARKER, '', "@see https://developer.jortt.nl/#tag-" . str_replace('_', '-', $tag)];
        if ($inputs) {
            array_push($doc, '', ...array_values($inputs));
        }

        return "<?php\n\ndeclare(strict_types=1);\n\nnamespace JCIT\\jortt\\endpoints;\n\n"
            . implode('', array_map(fn (string $use): string => "use {$use};\n", $uses))
            . ($uses ? "\n" : '')
            . $this->doc($doc)
            . 'class ' . self::studly($tag) . "Endpoint extends BaseEndpoint\n{\n"
            . implode("\n", $methods)
            . "}\n";
    }

    /**
     * @param list<string> $tags
     */
    private function endpoints(array $tags): string
    {
        sort($tags);
        $code = "<?php\n\ndeclare(strict_types=1);\n\nnamespace JCIT\\jortt;\n\n";
        foreach ($tags as $tag) {
            $code .= 'use JCIT\jortt\endpoints\\' . self::studly($tag) . "Endpoint;\n";
        }
        $code .= "\n" . $this->doc([self::MARKER]) . "abstract class Endpoints\n{\n";
        foreach ($tags as $tag) {
            $code .= '    public readonly ' . self::studly($tag) . 'Endpoint $' . lcfirst(self::studly($tag)) . ";\n";
        }
        $code .= "\n    protected function __construct(JorttApiClient \$client)\n    {\n";
        foreach ($tags as $tag) {
            $code .= '        $this->' . lcfirst(self::studly($tag)) . ' = new ' . self::studly($tag) . "Endpoint(\$client);\n";
        }

        return $code . "    }\n}\n";
    }

    /**
     * @return array<string, string> The content of the files by their path in src
     */
    public function generate(): array
    {
        $files = [];
        $endpoints = [];
        foreach ($this->operations() as $operation) {
            $endpoints[$operation->tag][] = $operation;
        }
        foreach ($endpoints as $tag => $operations) {
            $files['endpoints/' . self::studly($tag) . 'Endpoint.php'] = $this->endpoint($tag, $operations);
        }
        foreach ($this->specification['components']['schemas'] as $name => $schema) {
            if ($this->isInput($name)) {
                continue;
            }
            $path = "resources/{$this->className($name)}.php";
            if (isset($files[$path])) {
                throw new \UnexpectedValueException("There is more than one schema for {$path}.");
            }
            $files[$path] = $this->resource($name, $schema);
        }
        $files['Endpoints.php'] = $this->endpoints(array_keys($endpoints));
        $files['auth/Scope.php'] = $this->scope();
        ksort($files);

        return $files;
    }

    /**
     * The array shapes of a request body, including the ones it refers to.
     *
     * @return array<string, string>
     */
    private function inputs(string $name): array
    {
        $schema = $this->specification['components']['schemas'][$name];
        $fields = [];
        $result = [];
        foreach ($schema['properties'] as $property => $propertySchema) {
            $optional = in_array($property, $schema['required'] ?? [], true) ? '' : '?';
            $fields[] = "    {$property}{$optional}: {$this->arrayShape($propertySchema)},";
            $type = $this->unwrap($propertySchema);
            $type = $type['items'] ?? $type;
            if (isset($type['$ref'])) {
                $result += $this->inputs(Operation::reference($type));
            }
        }
        $class = $this->className($name);

        $shape = $fields ? "array{\n" . implode("\n", $fields) . "\n}" : 'array{}';

        return $result + [$class => "@phpstan-type {$class} {$shape}"];
    }

    private function isInput(string $name): bool
    {
        return str_ends_with($this->className($name), 'Input');
    }

    private function method(string $name, Operation $operation): string
    {
        $doc = [$operation->summary . '.'];
        if ($operation->description) {
            array_push($doc, '', trim($operation->description));
        }
        if ($operation->scopes) {
            // A higher level includes the lower ones, so only the lowest level of every module is relevant
            $scopes = [];
            foreach ($operation->scopes as $scope) {
                $scopes[strstr($scope, ':', true)] ??= "`{$scope}`";
            }
            array_push($doc, '', 'Required scope: ' . implode(' or ', $scopes));
        }
        $doc[] = '';

        $required = [];
        $optional = [];
        $pathArguments = [];
        foreach ($operation->pathParameters as $parameter => $data) {
            $argument = self::camel($parameter);
            $type = $this->scalar($data['schema']['type']);
            $required[] = "{$type} \${$argument}";
            $pathArguments[] = "'{$parameter}' => \${$argument}";
            $doc[] = $this->parameterDoc($this->arrayShape($data['schema']), $argument, $data);
        }
        if ($operation->input) {
            $isOptional = empty($this->specification['components']['schemas'][$operation->input]['required']);
            $isOptional ? $optional[] = 'array $data = []' : $required[] = 'array $data';
            $doc[] = '@param array<string, mixed> $data';
            $doc[] = "@phpstan-param {$this->className($operation->input)} \$data";
        }
        $query = [];
        foreach ($operation->queryParameters as $parameter => $data) {
            $argument = self::camel($parameter);
            $isRequired = $data['required'] ?? false;
            $type = $data['schema']['type'] === 'array' ? 'array' : $this->scalar($data['schema']['type']);
            $isRequired ? $required[] = "{$type} \${$argument}" : $optional[] = "?{$type} \${$argument} = null";
            $query[] = "'{$parameter}' => \${$argument}";
            $doc[] = $this->parameterDoc($this->arrayShape($data['schema']) . ($isRequired ? '' : '|null'), $argument, $data);
        }

        $path = "'{$operation->path}'";
        if ($pathArguments) {
            $path = "\$this->path({$path}, [" . implode(', ', $pathArguments) . '])';
        }
        $arguments = [];
        if ($operation->output) {
            $arguments[] = $this->className($operation->output) . '::class';
        }
        if (!$operation->isPage) {
            $arguments[] = "'{$operation->method}'";
        }
        $arguments[] = $path;
        if ($query) {
            $arguments[] = "query: [\n" . implode('', array_map(fn (string $line): string => "                {$line},\n", $query)) . '            ]';
        }
        if ($operation->input) {
            $arguments[] = 'body: $data';
        }

        [$returnType, $call] = match (true) {
            $operation->isPage => ['Page', 'return $this->requestPage'],
            is_null($operation->output) => ['void', '$this->client->request'],
            default => [$this->className($operation->output), 'return $this->requestResource'],
        };
        if ($operation->isPage) {
            $doc[] = "@return Page<{$this->className((string) $operation->output)}>";
        }
        if (end($doc) === '') {
            array_pop($doc);
        }

        $parameters = [...$required, ...$optional];
        $signature = "    public function {$name}(" . implode(', ', $parameters) . "): {$returnType}\n    {\n";
        if (strlen(strtok($signature, "\n") ?: '') > self::WIDTH) {
            $signature = "    public function {$name}(\n"
                . implode('', array_map(fn (string $parameter): string => "        {$parameter},\n", $parameters))
                . "    ): {$returnType} {\n";
        }

        return $this->doc($doc, 4)
            . $signature
            . "        {$call}(\n"
            . implode('', array_map(fn (string $argument): string => "            {$argument},\n", $arguments))
            . "        );\n    }\n";
    }

    /**
     * @return list<Operation>
     */
    public function operations(): array
    {
        $operations = [];
        foreach ($this->specification['paths'] as $path => $methods) {
            foreach ($methods as $method => $data) {
                $operations[] = new Operation(strtoupper($method), $path, $data);
            }
        }

        return $operations;
    }

    /**
     * @param array<string, mixed> $data
     */
    private function parameterDoc(string $type, string $name, array $data): string
    {
        return rtrim("@param {$type} \${$name} " . str_replace("\n", ' ', $data['description'] ?? ''));
    }

    /**
     * @param array<string, mixed> $schema
     */
    private function resource(string $name, array $schema): string
    {
        $class = $this->className($name);
        $required = [];
        $assignments = [];
        foreach ($schema['properties'] as $property => $propertySchema) {
            $type = $this->unwrap($propertySchema);
            $nullable = $type['nullable'] || !in_array($property, $schema['required'] ?? [], true);
            $value = "\$data['{$property}'] ?? null";
            $documentedType = null;
            if (isset($type['$ref'])) {
                $phpType = $this->className(Operation::reference($type));
                $value = $nullable
                    ? "isset(\$data['{$property}']) ? {$phpType}::fromArray(\$data['{$property}']) : null"
                    : "{$phpType}::fromArray({$value})";
            } elseif ($type['type'] === 'array') {
                $phpType = 'array';
                $documentedType = $this->arrayShape(['type' => 'array'] + $type);
                if (isset($type['items']['$ref'])) {
                    if ($nullable) {
                        throw new \UnexpectedValueException("{$name}.{$property} is a nullable list of objects.");
                    }
                    $value = "{$this->className(Operation::reference($type['items']))}::fromList({$value})";
                }
            } else {
                $phpType = $this->scalar($type['type']);
                $documentedType = isset($type['enum']) ? $this->arrayShape(['type' => $type['type'], 'enum' => $type['enum']]) : null;
            }

            $doc = isset($propertySchema['description']) ? [$propertySchema['description']] : [];
            if ($documentedType) {
                array_push($doc, ...($doc ? [''] : []), ...["@var {$documentedType}" . ($nullable ? '|null' : '')]);
            }
            $required[] = ($doc ? $this->doc($doc, 8) : '') . '        public ' . ($nullable ? '?' : '') . "{$phpType} \${$property},\n";
            $assignments[] = "            {$property}: {$value},\n";
        }

        return "<?php\n\ndeclare(strict_types=1);\n\nnamespace JCIT\\jortt\\resources;\n\n"
            . $this->doc([...(isset($schema['description']) ? [trim($schema['description']), ''] : []), self::MARKER])
            . "final readonly class {$class} extends BaseResource\n{\n"
            . "    public function __construct(\n" . implode('', $required) . "    ) {\n    }\n\n"
            . "    public static function fromArray(array \$data): static\n    {\n"
            . "        return new self(\n" . implode('', $assignments) . "        );\n    }\n}\n";
    }

    private function scalar(string $type): string
    {
        return match ($type) {
            'boolean' => 'bool',
            'integer' => 'int',
            'string' => 'string',
            default => throw new \UnexpectedValueException("Unknown type {$type}."),
        };
    }

    private function scope(): string
    {
        $scopes = $this->specification['components']['securitySchemes']['OAuth2']['flows']['clientCredentials']['scopes'];
        $code = "<?php\n\ndeclare(strict_types=1);\n\nnamespace JCIT\\jortt\\auth;\n\n"
            . $this->doc(['A higher level includes the lower ones.', '', self::MARKER, '', '@see https://developer.jortt.nl/#scopes'])
            . "enum Scope: string\n{\n";
        foreach ($scopes as $scope => $description) {
            $code .= "    /** {$description} */\n    case " . self::studly(str_replace(':', '_', $scope)) . " = '{$scope}';\n";
        }

        return $code . "\n    /**\n     * @param list<self> \$scopes\n     */\n"
            . "    public static function toString(array \$scopes): string\n    {\n"
            . "        return implode(' ', array_column(\$scopes, 'value'));\n    }\n}\n";
    }

    private static function camel(string $name): string
    {
        return lcfirst(self::studly(rtrim($name, '[]')));
    }

    public static function studly(string $name): string
    {
        return str_replace('_', '', ucwords($name, '_'));
    }

    /**
     * The schema without null as one of its types.
     *
     * @param array<string, mixed> $schema
     * @return array<string, mixed>
     */
    private function unwrap(array $schema): array
    {
        $nullable = $schema['nullable'] ?? false;
        if (isset($schema['anyOf'])) {
            $types = array_values(array_filter($schema['anyOf'], fn (array $type): bool => ($type['type'] ?? '') !== 'null'));
            $nullable = count($types) < count($schema['anyOf']);
            [$schema] = count($types) === 1 ? $types : throw new \UnexpectedValueException('Unknown type ' . json_encode($schema));
        } elseif (is_array($schema['type'] ?? null)) {
            $types = array_values(array_diff($schema['type'], ['null']));
            $nullable = count($types) < count($schema['type']);
            [$schema['type']] = count($types) === 1 ? $types : throw new \UnexpectedValueException('Unknown type ' . json_encode($schema));
        }

        return ['nullable' => $nullable] + $schema;
    }
}
