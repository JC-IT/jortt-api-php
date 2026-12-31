<?php

declare(strict_types=1);

namespace JCIT\jortt\tests;

use GuzzleHttp\Psr7\Response;
use JCIT\jortt\JorttApiClient;
use JCIT\jortt\resources\PayrollJournalEntry;
use PHPUnit\Framework\TestCase;

class PageTest extends TestCase
{
    use MockedClientTrait;

    private function page(int $page, int $last): Response
    {
        $specification = json_decode((string) file_get_contents(__DIR__ . '/../spec/openapi.json'), true);
        $schemas = $specification['components']['schemas'];
        $item = (new SchemaFaker($schemas))->fake($schemas['PayrollJournalEntry'], true);

        return $this->response([
            'data' => [['id' => "{$page}a"] + $item, ['id' => "{$page}b"] + $item],
            '_links' => ['previous' => $page - 1, 'self' => $page, 'next' => $page < $last ? $page + 1 : 0],
        ]);
    }

    /**
     * @param iterable<PayrollJournalEntry> $items
     * @return list<string>
     */
    private function ids(iterable $items): array
    {
        $result = [];
        foreach ($items as $item) {
            $result[] = $item->id;
        }

        return $result;
    }

    public function testNextAndPrevious(): void
    {
        $client = new JorttApiClient('token', $this->mockHttpClient($this->page(1, 2), $this->page(2, 2), $this->page(1, 2)));
        $first = $client->payrollJournalEntries->list(year: 2026);
        $this->assertCount(2, $first);
        $this->assertNull($first->previous());

        $second = $first->next();
        $this->assertSame(['2a', '2b'], $this->ids($second ?? []));
        $this->assertNull($second?->next());
        $this->assertSame(['1a', '1b'], $this->ids($second?->previous() ?? []));

        // The filters must be the same for every page
        $this->assertSame('year=2026', $this->request()->getUri()->getQuery());
        $this->assertSame('page=2&year=2026', $this->request(1)->getUri()->getQuery());
        $this->assertSame('page=1&year=2026', $this->request(2)->getUri()->getQuery());
    }

    public function testAll(): void
    {
        $client = new JorttApiClient('token', $this->mockHttpClient($this->page(1, 3), $this->page(2, 3), $this->page(3, 3)));
        $items = $client->payrollJournalEntries->list()->all();
        $this->assertCount(1, $this->history, 'The other pages are only requested when needed.');
        $this->assertSame(['1a', '1b', '2a', '2b', '3a', '3b'], $this->ids($items));
        $this->assertCount(3, $this->history);
    }
}
