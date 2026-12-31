<?php

declare(strict_types=1);

namespace JCIT\jortt;

use JCIT\jortt\endpoints\AttachmentsEndpoint;
use JCIT\jortt\endpoints\BankAccountsEndpoint;
use JCIT\jortt\endpoints\BudgetsEndpoint;
use JCIT\jortt\endpoints\CustomersEndpoint;
use JCIT\jortt\endpoints\EstimatesEndpoint;
use JCIT\jortt\endpoints\ExpensesEndpoint;
use JCIT\jortt\endpoints\InboxEndpoint;
use JCIT\jortt\endpoints\InvoicesEndpoint;
use JCIT\jortt\endpoints\LabelsEndpoint;
use JCIT\jortt\endpoints\OrganizationsEndpoint;
use JCIT\jortt\endpoints\PaymentsEndpoint;
use JCIT\jortt\endpoints\PayrollJournalEntriesEndpoint;
use JCIT\jortt\endpoints\ProjectsEndpoint;
use JCIT\jortt\endpoints\ReportsEndpoint;
use JCIT\jortt\endpoints\StartBalancesEndpoint;
use JCIT\jortt\endpoints\TradenamesEndpoint;
use JCIT\jortt\endpoints\UsersEndpoint;

/**
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 */
abstract class Endpoints
{
    public readonly AttachmentsEndpoint $attachments;
    public readonly BankAccountsEndpoint $bankAccounts;
    public readonly BudgetsEndpoint $budgets;
    public readonly CustomersEndpoint $customers;
    public readonly EstimatesEndpoint $estimates;
    public readonly ExpensesEndpoint $expenses;
    public readonly InboxEndpoint $inbox;
    public readonly InvoicesEndpoint $invoices;
    public readonly LabelsEndpoint $labels;
    public readonly OrganizationsEndpoint $organizations;
    public readonly PaymentsEndpoint $payments;
    public readonly PayrollJournalEntriesEndpoint $payrollJournalEntries;
    public readonly ProjectsEndpoint $projects;
    public readonly ReportsEndpoint $reports;
    public readonly StartBalancesEndpoint $startBalances;
    public readonly TradenamesEndpoint $tradenames;
    public readonly UsersEndpoint $users;

    protected function __construct(JorttApiClient $client)
    {
        $this->attachments = new AttachmentsEndpoint($client);
        $this->bankAccounts = new BankAccountsEndpoint($client);
        $this->budgets = new BudgetsEndpoint($client);
        $this->customers = new CustomersEndpoint($client);
        $this->estimates = new EstimatesEndpoint($client);
        $this->expenses = new ExpensesEndpoint($client);
        $this->inbox = new InboxEndpoint($client);
        $this->invoices = new InvoicesEndpoint($client);
        $this->labels = new LabelsEndpoint($client);
        $this->organizations = new OrganizationsEndpoint($client);
        $this->payments = new PaymentsEndpoint($client);
        $this->payrollJournalEntries = new PayrollJournalEntriesEndpoint($client);
        $this->projects = new ProjectsEndpoint($client);
        $this->reports = new ReportsEndpoint($client);
        $this->startBalances = new StartBalancesEndpoint($client);
        $this->tradenames = new TradenamesEndpoint($client);
        $this->users = new UsersEndpoint($client);
    }
}
