<?php

declare(strict_types=1);

namespace JCIT\jortt\tests;

use GuzzleHttp\Psr7\Response;
use JCIT\jortt\generator\Generator;
use JCIT\jortt\generator\Operation;
use JCIT\jortt\JorttApiClient;
use JCIT\jortt\Page;
use JCIT\jortt\resources\BaseResource;
use Opis\JsonSchema\Errors\ErrorFormatter;
use Opis\JsonSchema\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Calls the method of every operation, and compares the request and the response with the specification of Jortt.
 */
class ContractTest extends TestCase
{
    use MockedClientTrait;

    private const string SPECIFICATION = __DIR__ . '/../spec/openapi.json';
    private static ?Validator $validator = null;

    /**
     * @return iterable<string, array{Operation, bool}>
     */
    public static function operations(): iterable
    {
        foreach ((new Generator((string) file_get_contents(self::SPECIFICATION)))->operations() as $operation) {
            yield "{$operation->id} complete" => [$operation, true];
            yield "{$operation->id} minimal" => [$operation, false];
        }
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private static function schemas(): array
    {
        static $schemas = null;
        return $schemas ??= json_decode((string) file_get_contents(self::SPECIFICATION), true)['components']['schemas'];
    }

    private function assertMatchesSchema(string $schema, string $json): void
    {
        if (is_null(self::$validator)) {
            self::$validator = new Validator();
            $specification = json_decode((string) file_get_contents(self::SPECIFICATION));
            self::$validator->resolver()?->registerRaw($specification, 'https://api.jortt.nl/openapi.json');
        }

        $error = self::$validator->validate(
            json_decode($json),
            "https://api.jortt.nl/openapi.json#/components/schemas/{$schema}",
        )->error();
        $this->assertNull($error, $error ? "{$schema}: " . json_encode((new ErrorFormatter())->format($error)) : '');
    }

    /**
     * @param array<mixed> $data
     * @return array<mixed>
     */
    private function withoutNull(array $data): array
    {
        return array_filter(
            array_map(fn (mixed $value): mixed => is_array($value) ? $this->withoutNull($value) : $value, $data),
            fn (mixed $value): bool => !is_null($value),
        );
    }

    #[DataProvider('operations')]
    public function testOperation(Operation $operation, bool $complete): void
    {
        $faker = new SchemaFaker(self::schemas());

        // The arguments, by name so the test does not depend on their order
        $path = $operation->path;
        $query = [];
        $arguments = [];
        foreach ($operation->pathParameters as $name => $parameter) {
            $value = $faker->fake($parameter['schema'], true);
            $arguments[lcfirst(Generator::studly($name))] = $value;
            $path = str_replace("{{$name}}", (string) $value, $path);
        }
        foreach ($operation->queryParameters as $name => $parameter) {
            if ($complete || ($parameter['required'] ?? false)) {
                $value = $faker->fake($parameter['schema'], true);
                $arguments[lcfirst(Generator::studly(rtrim($name, '[]')))] = $value;
                $query[] = rawurlencode($name) . '=' . (is_bool($value) ? 'true' : (is_array($value) ? $value[0] : $value));
            }
        }
        if ($operation->input) {
            $arguments['data'] = $faker->fake(self::schemas()[$operation->input], $complete);
        }

        // The response
        $data = $operation->output ? $faker->fake(self::schemas()[$operation->output], $complete) : null;
        if ($operation->output) {
            $this->assertMatchesSchema($operation->output, (string) json_encode($data));
        }
        $response = $operation->isPage
            ? ['data' => [$data, $data], '_links' => ['previous' => 0, 'self' => 1, 'next' => 0]]
            : ['data' => $data];
        $client = new JorttApiClient('token', $this->mockHttpClient(
            $operation->output ? $this->response($response, $operation->status) : new Response($operation->status),
        ));

        $endpoint = $client->{lcfirst(Generator::studly($operation->tag))};
        $result = $endpoint->{$operation->methodName()}(...$arguments);

        $this->assertCount(1, $this->history);
        $this->assertSame($operation->method, $this->request()->getMethod());
        $this->assertSame($path, $this->request()->getUri()->getPath());
        $this->assertSame(implode('&', $query), $this->request()->getUri()->getQuery());
        $body = (string) $this->request()->getBody();
        if ($operation->input) {
            $this->assertMatchesSchema($operation->input, $body);
            $this->assertEquals($arguments['data'], json_decode($body, true));
        } else {
            $this->assertSame('', $body);
        }

        // Every value must be available in the result
        if ($operation->isPage) {
            $this->assertInstanceOf(Page::class, $result);
            $this->assertCount(2, $result);
            $actual = json_decode((string) json_encode($result->items), true);
            $this->assertEquals($this->withoutNull([$data, $data]), $this->withoutNull($actual));
        } elseif ($operation->output) {
            $this->assertInstanceOf(BaseResource::class, $result);
            // Fields that are left out of the response are null
            $actual = json_decode((string) json_encode($result), true);
            $this->assertEquals($this->withoutNull($data), $this->withoutNull($actual));
        } else {
            $this->assertNull($result);
        }
    }

    public function testGeneratedFilesAreUpToDate(): void
    {
        $source = dirname(__DIR__) . '/src';
        $files = (new Generator((string) file_get_contents(self::SPECIFICATION)))->generate();
        foreach ($files as $path => $content) {
            $this->assertStringEqualsFile("{$source}/{$path}", $content, 'Run `composer generate`.');
        }

        $generated = array_filter(
            [...glob("{$source}/*.php") ?: [], ...glob("{$source}/*/*.php") ?: []],
            fn (string $file): bool => str_contains((string) file_get_contents($file), Generator::MARKER),
        );
        $this->assertCount(count($files), $generated, 'There are generated files that are no longer needed, run `composer generate`.');
    }
}
