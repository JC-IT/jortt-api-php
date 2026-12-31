<?php

declare(strict_types=1);

namespace JCIT\jortt\generator;

/**
 * One method and path of the specification, and the method of the endpoint it becomes.
 */
final readonly class Operation
{
    /** For names that would be the same as another one of the endpoint, or do not say what they are about */
    private const array METHOD_NAMES = [
        'DeleteExpenses' => 'deleteMultiple',
        'DeleteReceipts' => 'deleteMultipleReceipts',
        'GetBudgets' => 'list',
        'GetLedgerAccountStartBalance' => 'getLedgerAccount',
        'SetLedgerAccountStartBalance' => 'setLedgerAccount',
        'GetNextPossibleInvoiceNumber' => 'getNextPossibleNumber',
        'ListBankTransactionSourcesV5' => 'listBankTransactionPaymentMethodSources',
    ];

    public string $id;
    public string $tag;
    public string $summary;
    public string $description;
    /** @var list<string> */
    public array $scopes;
    /** @var array<string, array<string, mixed>> */
    public array $pathParameters;
    /** @var array<string, array<string, mixed>> */
    public array $queryParameters;
    /** The schema of the request body */
    public ?string $input;
    /** The schema of the response, or of the items when it is a page */
    public ?string $output;
    public bool $isPage;
    public int $status;

    /**
     * @param array<string, mixed> $data
     */
    public function __construct(public string $method, public string $path, array $data)
    {
        $this->id = $data['operationId'];
        [$this->tag] = $data['tags'];
        $this->summary = $data['summary'];
        $this->description = $data['description'] ?? '';
        $this->scopes = array_values(array_map(fn (array $scope): string => $scope['OAuth2'][0], $data['security'] ?? []));

        $parameters = array_column($data['parameters'] ?? [], null, 'name');
        $this->pathParameters = array_filter($parameters, fn (array $parameter): bool => $parameter['in'] === 'path');
        $this->queryParameters = array_filter($parameters, fn (array $parameter): bool => $parameter['in'] === 'query');
        $this->input = isset($data['requestBody'])
            ? self::reference($data['requestBody']['content']['application/json']['schema'])
            : null;

        $statuses = array_values(array_filter(array_keys($data['responses']), fn (int|string $code): bool => (int) $code < 300));
        $this->status = (int) $statuses[0];
        $properties = $data['responses'][$this->status]['content']['application/json']['schema']['properties'] ?? null;
        $this->isPage = isset($properties['_links']);
        $this->output = is_null($properties)
            ? null
            : self::reference($this->isPage ? $properties['data']['items'] : $properties['data']);
    }

    /**
     * The name without the resource, since that is already the name of the endpoint: SetInvoiceLabels becomes setLabels
     */
    public function methodName(): string
    {
        if (isset(self::METHOD_NAMES[$this->id])) {
            return self::METHOD_NAMES[$this->id];
        }

        $plural = Generator::studly($this->tag);
        $singular = (string) preg_replace('/ies$/', 'y', $plural);
        $singular = $singular === $plural ? (string) preg_replace('/s$/', '', $plural) : $singular;
        $name = (string) preg_replace('/V\d+$/', '', $this->id);

        // The verb must remain, in InvoiceEstimate that is Invoice
        return lcfirst((string) preg_replace("/^([A-Z][a-z]+.*?)({$plural}|{$singular})(?![a-z])/", '$1', $name, 1));
    }

    /**
     * @param array<string, mixed> $schema
     */
    public static function reference(array $schema): string
    {
        return basename($schema['$ref'] ?? throw new \UnexpectedValueException('Not a reference: ' . json_encode($schema)));
    }
}
