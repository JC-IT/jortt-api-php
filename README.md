# Jortt API client for PHP

[![Build status](https://github.com/JC-IT/jortt-api-php/actions/workflows/ci.yaml/badge.svg?branch=master)](https://github.com/JC-IT/jortt-api-php/actions/workflows/ci.yaml?query=branch%3Amaster)
[![Code coverage](https://img.shields.io/endpoint?url=https%3A%2F%2Fraw.githubusercontent.com%2FJC-IT%2Fjortt-api-php%2Fbadges%2Fcoverage.json)](https://github.com/JC-IT/jortt-api-php/actions/workflows/ci.yaml?query=branch%3Amaster)
[![Latest version](https://img.shields.io/packagist/v/jc-it/jortt-api-php)](https://packagist.org/packages/jc-it/jortt-api-php)
[![PHP version](https://img.shields.io/packagist/dependency-v/jc-it/jortt-api-php/php)](https://packagist.org/packages/jc-it/jortt-api-php)
[![License](https://img.shields.io/packagist/l/jc-it/jortt-api-php)](LICENSE)

Client for v5 of the [API](https://developer.jortt.nl) of [Jortt](https://www.jortt.nl), the Dutch bookkeeping and invoicing
application. It supports every endpoint, with typed responses and automatic access tokens.

This is not an official package of Jortt.

## Installation

```bash
composer require jc-it/jortt-api-php
```

## Usage

[Register an application](https://app.jortt.nl/new_profile/api/jortt/oauth_applications/list) in Jortt to get a client id and
secret. An access token is requested when it is needed, and replaced when it expires.

```php
use JCIT\jortt\auth\ClientCredentials;
use JCIT\jortt\auth\Scope;
use JCIT\jortt\JorttApiClient;

$jortt = new JorttApiClient(new ClientCredentials($clientId, $clientSecret, [Scope::InvoicingAdmin]));

$customer = $jortt->customers->create([
    'is_private' => false,
    'customer_name' => 'Example B.V.',
    'address_street' => 'Street 1',
    'address_postal_code' => '1234 AB',
    'address_city' => 'City',
]);

$invoice = $jortt->invoices->create([
    'customer_id' => $customer->id,
    'line_items' => [
        [
            'description' => 'Consultancy',
            'quantity' => '2',
            'amount' => ['value' => '100.00', 'currency' => 'EUR'],
            'vat' => ['value' => '0.21'],
        ],
    ],
]);

$invoice = $jortt->invoices->send($invoice->id, ['send_method' => 'email']);
echo $invoice->invoice_number;
echo $jortt->invoices->download($invoice->id)->download_location;
```

- The names of the fields are the same as in the [documentation of Jortt](https://developer.jortt.nl). The required scopes are in
  the documentation of every method.
- The parameters have array shapes, so PHPStan reports missing and unknown fields.
- Amounts are strings, to prevent rounding differences. Percentages are strings with a fraction: `0.21` is 21%.
- `send` gives the invoice its number. `createAndSend` and `creditAndSend` return a draft without a number, since Jortt sends it
  in the background: get the invoice until its `invoice_status` is `sent`.
- An update replaces the whole record: Jortt clears the fields that are left out.

### Endpoints

`attachments`, `bankAccounts`, `budgets`, `customers`, `estimates`, `expenses`, `inbox`, `invoices`, `labels`, `organizations`,
`payments`, `payrollJournalEntries`, `projects`, `reports`, `startBalances`, `tradenames` and `users`.

An endpoint that is newer than this package can be used with `request`:

```php
$response = $jortt->request('GET', '/v5/new_endpoint', query: ['page' => 1]);
```

### Lists

Jortt returns at most 100 items per page.

```php
$page = $jortt->invoices->list(invoiceStatus: 'unpaid');
foreach ($page as $invoice) {
    // The invoices of this page
}
$nextPage = $page->next();

foreach ($page->all() as $invoice) {
    // The invoices of all pages, the next page is requested when it is needed
}
```

Use named arguments for the filters, since their order can change when Jortt adds one.

### Errors

All exceptions extend `JCIT\jortt\exceptions\JorttException`:

| Exception | |
|---|---|
| `ApiException` | Jortt refused the request. The code is the HTTP status, `errorKey` and `details` contain the reason. |
| `AuthenticationException` | There was no access token given, i.e. because the client secret or a scope is not valid. |
| `ConnectionException` | There was no response, it is unknown whether the request has been handled. |
| `UnexpectedResponseException` | The response does not have the documented format. |

```php
try {
    $jortt->invoices->send($id, ['send_method' => 'email']);
} catch (ApiException $e) {
    if (!$e->hasDetail('already_sent')) {
        throw $e;
    }
}
```

Jortt allows 10 requests per second. A request that is refused because of this limit is sent again up to 3 times, see `maxRetries`.
Other requests are never sent again automatically, since that could create something twice.

### Applications for other administrations

An application other administrations connect to uses the authorization code grant. `JorttProvider` is a provider for
[league/oauth2-client](https://oauth2-client.thephpleague.com):

```php
$provider = new JorttProvider(['clientId' => $clientId, 'clientSecret' => $clientSecret, 'redirectUri' => $redirectUri]);

// Redirect the user, and keep $provider->getState() in the session to compare it after the redirect
$url = $provider->getAuthorizationUrl(['scope' => Scope::toString([Scope::InvoicingRead])]);

// After the redirect
$token = $provider->getAccessToken('authorization_code', ['code' => $_GET['code']]);

// Every new token has a new refresh token, so it must be stored
$jortt = new JorttApiClient(new RefreshToken($provider, $token, function (AccessTokenInterface $token): void {
    // Store json_encode($token), it can be restored with new AccessToken(json_decode($json, true))
}));
```

## Development

The endpoints and resources are generated from the [specification of Jortt](https://api.jortt.nl/docs/openapi) in `spec`.

| Command | |
|---|---|
| `composer update-spec` | Download the current specification and generate the code |
| `composer generate` | Generate the code after changing the generator |
| `composer test` | Test every operation against the specification, without connecting to Jortt |
| `composer test-live` | Test with a real account, see `tests/live/LiveTest.php` |
| `composer analyse` | Run PHPStan |
| `composer lint` | Check the code style |

## Credits

- [Joey Claessen](https://github.com/joester89)
