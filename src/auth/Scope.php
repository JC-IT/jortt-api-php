<?php

declare(strict_types=1);

namespace JCIT\jortt\auth;

/**
 * A higher level includes the lower ones.
 *
 * Generated from the specification of Jortt, run `composer generate` instead of changing this file.
 *
 * @see https://developer.jortt.nl/#scopes
 */
enum Scope: string
{
    /** Read the company settings */
    case AccountRead = 'account:read';
    /** Read and change the company settings */
    case AccountWrite = 'account:write';
    /** Administer the company settings */
    case AccountAdmin = 'account:admin';
    /** Read the bookkeeping */
    case BookkeepingRead = 'bookkeeping:read';
    /** Read and change the bookkeeping */
    case BookkeepingWrite = 'bookkeeping:write';
    /** Administer the bookkeeping */
    case BookkeepingAdmin = 'bookkeeping:admin';
    /** Read hours and projects */
    case HoursAndProjectsRead = 'hours_and_projects:read';
    /** Read and change hours and projects */
    case HoursAndProjectsWrite = 'hours_and_projects:write';
    /** Administer hours and projects */
    case HoursAndProjectsAdmin = 'hours_and_projects:admin';
    /** Read the inbox */
    case InboxRead = 'inbox:read';
    /** Read and change the inbox */
    case InboxWrite = 'inbox:write';
    /** Administer the inbox */
    case InboxAdmin = 'inbox:admin';
    /** Read invoicing */
    case InvoicingRead = 'invoicing:read';
    /** Read and change invoicing */
    case InvoicingWrite = 'invoicing:write';
    /** Administer invoicing */
    case InvoicingAdmin = 'invoicing:admin';
    /** Read payroll */
    case PayrollRead = 'payroll:read';
    /** Read and change payroll */
    case PayrollWrite = 'payroll:write';
    /** Administer payroll */
    case PayrollAdmin = 'payroll:admin';
    /** Read HR */
    case WorkforceRead = 'workforce:read';
    /** Read and change HR */
    case WorkforceWrite = 'workforce:write';
    /** Administer HR */
    case WorkforceAdmin = 'workforce:admin';

    /**
     * @param list<self> $scopes
     */
    public static function toString(array $scopes): string
    {
        return implode(' ', array_column($scopes, 'value'));
    }
}
