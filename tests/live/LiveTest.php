<?php

declare(strict_types=1);

namespace JCIT\jortt\tests\live;

use JCIT\jortt\auth\ClientCredentials;
use JCIT\jortt\auth\Scope;
use JCIT\jortt\exceptions\ApiException;
use JCIT\jortt\JorttApiClient;
use JCIT\jortt\resources\Invoice;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Creates customers and invoices in a real administration, so only use a separate account for this. Requires:
 * - JORTT_CLIENT_ID and JORTT_CLIENT_SECRET
 * - JORTT_TEST_COMPANY: the exact company name of the test account, to prevent running it in another administration
 * - JORTT_SCOPES: the scopes of the application, `invoicing:admin` by default. Reads that need another scope are skipped.
 */
class LiveTest extends TestCase
{
    private static ?JorttApiClient $client = null;

    protected function setUp(): void
    {
        if (self::$client) {
            return;
        }

        [$id, $secret, $company] = array_map(
            fn (string $name): string => (string) getenv($name),
            ['JORTT_CLIENT_ID', 'JORTT_CLIENT_SECRET', 'JORTT_TEST_COMPANY'],
        );
        if ($id === '' || $secret === '' || $company === '') {
            $this->markTestSkipped('JORTT_CLIENT_ID, JORTT_CLIENT_SECRET and JORTT_TEST_COMPANY are required.');
        }

        $scopes = array_map(Scope::from(...), explode(' ', getenv('JORTT_SCOPES') ?: Scope::InvoicingAdmin->value));
        $client = new JorttApiClient(new ClientCredentials($id, $secret, $scopes));
        $actual = $client->organizations->getCurrent()->company_name;
        if ($actual !== $company) {
            $this->fail("Connected to \"{$actual}\" instead of the test account, nothing has been changed.");
        }
        self::$client = $client;
    }

    private function client(): JorttApiClient
    {
        return self::$client ?? throw new \LogicException('There is no client.');
    }

    /**
     * @return iterable<string, array{\Closure(JorttApiClient): mixed}>
     */
    public static function reads(): iterable
    {
        yield 'bank accounts' => [fn (JorttApiClient $client) => $client->bankAccounts->list()];
        yield 'customers' => [fn (JorttApiClient $client) => $client->customers->list(archived: true)];
        yield 'estimates' => [fn (JorttApiClient $client) => $client->estimates->list()];
        yield 'expense ledger accounts' => [fn (JorttApiClient $client) => $client->expenses->listLedgerAccounts('cost')];
        yield 'expense VAT rates' => [fn (JorttApiClient $client) => $client->expenses->getVatRates()];
        yield 'expenses' => [fn (JorttApiClient $client) => $client->expenses->list()];
        yield 'invoice ledger accounts' => [fn (JorttApiClient $client) => $client->invoices->listLedgerAccounts()];
        yield 'invoices' => [fn (JorttApiClient $client) => $client->invoices->list(invoiceStatus: 'sent')];
        yield 'labels' => [fn (JorttApiClient $client) => $client->labels->list()];
        yield 'organizations' => [fn (JorttApiClient $client) => $client->organizations->list()];
        yield 'payroll' => [fn (JorttApiClient $client) => $client->payrollJournalEntries->list()];
        yield 'peppol schemes' => [fn (JorttApiClient $client) => $client->invoices->getPeppolSchemeCatalog()];
        yield 'projects' => [fn (JorttApiClient $client) => $client->projects->list()];
        yield 'receipts' => [fn (JorttApiClient $client) => $client->inbox->listReceipts()];
        yield 'report balance' => [fn (JorttApiClient $client) => $client->reports->getBalance((int) date('Y'))];
        yield 'report profit and loss' => [fn (JorttApiClient $client) => $client->reports->getProfitAndLoss((int) date('Y'))];
        yield 'summary balance' => [fn (JorttApiClient $client) => $client->reports->getBalanceSummary()];
        yield 'summary btw' => [fn (JorttApiClient $client) => $client->reports->getBtwSummary()];
        yield 'summary cash and bank' => [fn (JorttApiClient $client) => $client->reports->getCashAndBankSummary()];
        yield 'summary invoices' => [fn (JorttApiClient $client) => $client->reports->getInvoicesSummary()];
        yield 'summary profit and loss' => [fn (JorttApiClient $client) => $client->reports->getProfitAndLossSummary()];
        yield 'todos' => [fn (JorttApiClient $client) => $client->reports->getTodoCounts()];
        yield 'tradenames' => [fn (JorttApiClient $client) => $client->tradenames->list()];
        yield 'users' => [fn (JorttApiClient $client) => $client->users->list()];
    }

    /**
     * Fails with an exception when the response is not as documented
     *
     * @param \Closure(JorttApiClient): mixed $read
     */
    #[DataProvider('reads')]
    public function testRead(\Closure $read): void
    {
        try {
            $this->assertIsObject($read($this->client()));
        } catch (ApiException $e) {
            if ($e->errorKey !== 'scopes.insufficient') {
                throw $e;
            }
            $this->markTestSkipped('The application does not have the scope.');
        }
    }

    /**
     * The PDF is made after the invoice has been sent
     */
    private function download(string $id): string
    {
        for ($attempt = 1;; $attempt++) {
            try {
                return $this->client()->invoices->download($id)->download_location;
            } catch (ApiException $e) {
                if (!$e->hasDetail('no_pdf') || $attempt === 15) {
                    throw $e;
                }
                sleep(1);
            }
        }
    }

    private function waitUntilSent(string $id): Invoice
    {
        for ($attempt = 1; $attempt <= 15; $attempt++) {
            $invoice = $this->client()->invoices->get($id);
            if ($invoice->invoice_status === 'sent') {
                return $invoice;
            }
            sleep(1);
        }
        $this->fail("The invoice {$id} has not been sent within 15 seconds.");
    }

    public function testInvoice(): void
    {
        $client = $this->client();
        $name = 'API test ' . bin2hex(random_bytes(4));
        $data = [
            'is_private' => false,
            'customer_name' => $name,
            'address_street' => 'Teststraat 1',
            'address_postal_code' => '1234 AB',
            'address_city' => 'Teststad',
        ];
        $customer = $client->customers->create($data);

        try {
            $this->assertSame($name, $client->customers->get($customer->id)->customer_name);
            $this->assertCount(1, $client->customers->list(query: $name));
            $this->assertSame('Reference', $client->customers->update($customer->id, ['reference' => 'Reference'] + $data)->reference);
            $client->customers->getTotals($customer->id);
            $this->assertNotEmpty($client->customers->getVatPercentages($customer->id)->vats);

            $lines = [[
                'description' => 'Test',
                'quantity' => '2',
                'amount' => ['value' => '10.00', 'currency' => 'EUR'],
                'vat' => ['value' => '0.21'],
            ]];
            $draft = $client->invoices->create(['customer_id' => $customer->id, 'line_items' => $lines]);
            $this->assertSame('draft', $draft->invoice_status);
            $this->assertSame('24.20', $draft->invoice_total_incl_vat?->value);
            $client->invoices->getNextPossibleNumber($draft->id);
            $second = $client->invoices->create(['customer_id' => $customer->id, 'line_items' => $lines]);
            $client->invoices->delete($draft->id);
            try {
                $client->invoices->get($draft->id);
                $this->fail('The invoice must have been deleted.');
            } catch (ApiException $e) {
                $this->assertSame('resource.not_found', $e->errorKey);
            }

            // Nothing is mailed with the method self
            $invoice = $client->invoices->send($second->id, ['send_method' => 'self']);
            $this->assertSame('sent', $invoice->invoice_status);
            $this->assertNotNull($invoice->invoice_number);
            $this->assertStringStartsWith('https://', $this->download($invoice->id));

            $created = $client->invoices->createAndSend([
                'customer_id' => $customer->id,
                'line_items' => $lines,
                'payment_method' => 'already_paid',
                'send_method' => 'self',
            ]);
            $this->assertNotNull($this->waitUntilSent($created->id)->invoice_number);

            $credit = $client->invoices->creditAndSend($invoice->id, ['send_method' => 'self']);
            $this->assertSame($invoice->id, $this->waitUntilSent($credit->id)->credited_invoice_id);
        } finally {
            $client->customers->delete($customer->id);
        }
    }

    public function testInvalidParameters(): void
    {
        try {
            $this->client()->customers->create(['is_private' => false, 'customer_name' => 'API test without address']);
            $this->fail('An exception must be thrown.');
        } catch (ApiException $e) {
            $this->assertSame(422, $e->getCode());
            $this->assertSame('params.invalid', $e->errorKey);
            $this->assertNotEmpty($e->details);
        }
    }
}
