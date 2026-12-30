# Account Resource

The Account Resource allows you to create and look up sub-accounts, including their webhook configurations. The My Account Resource returns the registration status and commercial data of the account that owns the API key.

## Table of Contents

- [Getting Account Information](#getting-account-information)
- [Creating Sub-Accounts](#creating-sub-accounts)
- [Confirming Commercial Data](#confirming-commercial-data)
- [Webhook Configuration](#webhook-configuration)
- [Entity Reference](#entity-reference)
- [Best Practices](#best-practices)

## Getting Account Information

### Registration Status

`myAccount()` returns data of the account that owns the API key:

```php
use Leopaulo88\Asaas\Facades\Asaas;

$status = Asaas::myAccount()->status();

echo "General: {$status->general}\n";
echo "Commercial data: {$status->commercialInfo}\n";
echo "Bank account: {$status->bankAccountInfo}\n";
echo "Documents: {$status->documentation}\n";
```

Each field is `PENDING`, `AWAITING_APPROVAL`, `APPROVED` or `REJECTED`.

### Commercial Data

```php
$info = Asaas::myAccount()->commercialInfo();

echo "Name: {$info->name}\n";
echo "Email: {$info->email}\n";
echo "CPF/CNPJ: {$info->cpfCnpj}\n";
echo "Person Type: {$info->personType}\n";
echo "City: {$info->city?->name}\n";
```

### Sub-Accounts

```php
// List sub-accounts
$accounts = Asaas::accounts()->list(['cpfCnpj' => '12345678901']);

foreach ($accounts->getData() as $account) {
    echo "{$account->id}: {$account->name}\n";
}

// Find a sub-account
$account = Asaas::accounts()->find($accountId);

echo "Wallet: {$account->walletId}\n";
echo "Agency: {$account->accountNumber?->agency}\n";
echo "Account: {$account->accountNumber?->account}-{$account->accountNumber?->accountDigit}\n";
```

## Creating Sub-Accounts

Asaas requires `name`, `email`, `cpfCnpj`, `mobilePhone`, `incomeValue`, `address`, `addressNumber`, `province` and `postalCode`.

### Basic Account Creation

You can create sub-accounts using either array data or the fluent interface:

```php
use Leopaulo88\Asaas\Facades\Asaas;
use Leopaulo88\Asaas\Entities\Account\AccountCreate;

// Using array data
$accountData = [
    'name' => 'João Silva',
    'email' => 'joao@exemplo.com',
    'cpfCnpj' => '12345678901',
    'birthDate' => '1990-01-01',
    'phone' => '11999999999',
    'mobilePhone' => '11888888888',
    'address' => 'Rua das Flores, 123',
    'addressNumber' => '123',
    'complement' => 'Apto 45',
    'province' => 'Centro',
    'postalCode' => '01234-567',
    'companyType' => 'MEI',
    'site' => 'https://joao.com.br',
    'incomeValue' => 5000
];

$account = Asaas::accounts()->create($accountData);

// Using fluent interface
$account = Asaas::accounts()->create(
    (new AccountCreate)
        ->name('Maria Santos')
        ->email('maria@exemplo.com')
        ->cpfCnpj('98765432100')
        ->birthDate('1985-05-15')
        ->phone('11888888888')
        ->mobilePhone('11888888888')
        ->address('Av. Paulista, 1000')
        ->addressNumber('1000')
        ->province('Bela Vista')
        ->postalCode('01310-100')
        ->site('https://maria.com.br')
        ->incomeValue(7500)
);

echo "Account created with ID: {$account->id}\n";
echo "API Key: {$account->apiKey}\n";
```

## Confirming Commercial Data

Asaas requires sub-accounts to confirm their commercial data once a year. After the deadline, the API answers `403` to every endpoint except these two, which must be called with the sub-account's own API key:

```php
$myAccount = Asaas::withApiKey($subAccountApiKey)->myAccount();

$info = $myAccount->commercialInfo();
$info->commercialInfoExpiration->isExpired;     // bool
$info->commercialInfoExpiration->scheduledDate; // Carbon

$myAccount->updateCommercialInfo([
    'personType' => 'JURIDICA',
    'cpfCnpj' => '66625514000140',
    'companyType' => 'LIMITED',
    'companyName' => $info->availableCompanyNames[0],
    'incomeValue' => 25000,
    // ...every other field
]);
```

- Send every field: Asaas may erase the ones left out. `incomeValue` is required.
- When changing `companyName`, use exactly one of the values in `availableCompanyNames`.
- Changed data may trigger a new review of the account.
- Moving to another city resets the account's fiscal settings, if any, and cancels its scheduled invoices (NFS-e).
- `status()` may still return `APPROVED` after the data expires. Check `commercialInfoExpiration->isExpired` or listen to the `ACCOUNT_STATUS_COMMERCIAL_INFO_EXPIRED` webhook instead.

## Webhook Configuration

### Creating Account with Webhooks

You can configure webhooks during account creation to receive real-time notifications:

```php
// Using array data
$accountData = [
    'name' => 'João Silva',
    'email' => 'joao@exemplo.com',
    'cpfCnpj' => '12345678901',
    'mobilePhone' => '11999998888',
    'incomeValue' => 5000,
    'address' => 'Rua das Flores',
    'addressNumber' => '123',
    'province' => 'Centro',
    'postalCode' => '01234-567',
    'webhooks' => [
        [
            'name' => 'Payment WebhookCreate',
            'url' => 'https://meusite.com/webhook/payment',
            'email' => 'admin@meusite.com',
            'enabled' => true,
            'apiVersion' => 3,
            'authToken' => 'meu_token_secreto_123',
            'sendType' => 'SEQUENTIALLY',
            'events' => [
                'PAYMENT_CREATED',
                'PAYMENT_CONFIRMED',
                'PAYMENT_RECEIVED',
                'PAYMENT_OVERDUE'
            ]
        ]
    ]
];

$account = Asaas::accounts()->create($accountData);
```

### Using Webhook Entity with Fluent Interface

```php
use Leopaulo88\Asaas\Entities\Account\AccountCreate;
use Leopaulo88\Asaas\Entities\Webhook\WebhookCreate;

// Creating a payment webhook
$paymentWebhook = (new WebhookCreate)
    ->name('Payment Notifications')
    ->url('https://meusite.com/webhook/payments')
    ->email('financeiro@meusite.com')
    ->enabled(true)
    ->apiVersion(3)
    ->authToken('webhook_token_payments_123')
    ->sendType('SEQUENTIALLY')
    ->events([
        'PAYMENT_CREATED',
        'PAYMENT_CONFIRMED',
        'PAYMENT_RECEIVED',
        'PAYMENT_OVERDUE',
        'PAYMENT_REFUNDED'
    ]);

// Creating a subscription webhook
$subscriptionWebhook = (new WebhookCreate)
    ->name('Subscription Events')
    ->url('https://meusite.com/webhook/subscriptions')
    ->email('admin@meusite.com')
    ->enabled(true)
    ->sendType('NON_SEQUENTIALLY')
    ->events([
        'SUBSCRIPTION_CREATED',
        'SUBSCRIPTION_UPDATED',
        'SUBSCRIPTION_INACTIVATED'
    ]);

// Creating account with multiple webhooks
$account = Asaas::accounts()->create(
    (new AccountCreate)
        ->name('Empresa ABC Ltda')
        ->email('contato@empresaabc.com')
        ->cpfCnpj('12.345.678/0001-90')
        ->companyType('LIMITED')
        ->phone('1133334444')
        ->mobilePhone('11999998888')
        ->incomeValue(50000)
        ->address('Av. Paulista')
        ->addressNumber('1000')
        ->province('Bela Vista')
        ->postalCode('01310-100')
        ->webhooks([$paymentWebhook, $subscriptionWebhook])
);
```

### Single Webhook Configuration

```php
// Adding a single webhook
$webhook = (new WebhookCreate)
    ->name('All Events WebhookCreate')
    ->url('https://meusite.com/webhook/all')
    ->email('admin@meusite.com')
    ->enabled(true)
    ->authToken('master_webhook_token')
    ->sendType('SEQUENTIALLY')
    ->events([
        'PAYMENT_CREATED',
        'PAYMENT_CONFIRMED',
        'SUBSCRIPTION_CREATED',
        'TRANSFER_CREATED'
    ]);

$account = Asaas::accounts()->create(
    (new AccountCreate)
        ->name('Freelancer Silva')
        ->email('freelancer@exemplo.com')
        ->cpfCnpj('12345678901')
        ->mobilePhone('11999998888')
        ->incomeValue(5000)
        ->address('Rua das Flores')
        ->addressNumber('123')
        ->province('Centro')
        ->postalCode('01234-567')
        ->webhooks($webhook) // Single webhook
);
```

### Available Webhook Events

Some of the events you can subscribe to:

#### Payment Events
- `PAYMENT_CREATED` - Payment created
- `PAYMENT_AWAITING_RISK_ANALYSIS` - Payment awaiting risk analysis
- `PAYMENT_APPROVED_BY_RISK_ANALYSIS` - Payment approved by risk analysis
- `PAYMENT_REPROVED_BY_RISK_ANALYSIS` - Payment reproved by risk analysis
- `PAYMENT_AUTHORIZED` - Payment authorized
- `PAYMENT_UPDATED` - Payment updated
- `PAYMENT_CONFIRMED` - Payment confirmed
- `PAYMENT_RECEIVED` - Payment received
- `PAYMENT_CREDIT_CARD_CAPTURE_REFUSED` - Credit card capture refused
- `PAYMENT_ANTICIPATED` - Payment anticipated
- `PAYMENT_OVERDUE` - Payment overdue
- `PAYMENT_DELETED` - Payment deleted
- `PAYMENT_RESTORED` - Payment restored
- `PAYMENT_REFUNDED` - Payment refunded
- `PAYMENT_PARTIALLY_REFUNDED` - Payment partially refunded
- `PAYMENT_REFUND_IN_PROGRESS` - Payment refund in progress
- `PAYMENT_RECEIVED_IN_CASH_UNDONE` - Payment received in cash undone
- `PAYMENT_CHARGEBACK_REQUESTED` - Payment chargeback requested
- `PAYMENT_CHARGEBACK_DISPUTE` - Payment chargeback dispute
- `PAYMENT_AWAITING_CHARGEBACK_REVERSAL` - Payment awaiting chargeback reversal
- `PAYMENT_DUNNING_RECEIVED` - Payment dunning received
- `PAYMENT_DUNNING_REQUESTED` - Payment dunning requested
- `PAYMENT_BANK_SLIP_VIEWED` - Bank slip viewed
- `PAYMENT_CHECKOUT_VIEWED` - Checkout viewed

#### Subscription Events
- `SUBSCRIPTION_CREATED` - Subscription created
- `SUBSCRIPTION_UPDATED` - Subscription updated
- `SUBSCRIPTION_INACTIVATED` - Subscription inactivated
- `SUBSCRIPTION_DELETED` - Subscription deleted

#### Transfer Events
- `TRANSFER_CREATED` - Transfer created
- `TRANSFER_PENDING` - Transfer pending
- `TRANSFER_IN_BANK_PROCESSING` - Transfer in bank processing
- `TRANSFER_BLOCKED` - Transfer blocked
- `TRANSFER_DONE` - Transfer completed
- `TRANSFER_FAILED` - Transfer failed
- `TRANSFER_CANCELLED` - Transfer cancelled

#### Invoice Events
- `INVOICE_CREATED` - Invoice created
- `INVOICE_UPDATED` - Invoice updated
- `INVOICE_AUTHORIZED` - Invoice authorized
- `INVOICE_CANCELED` - Invoice canceled

### Webhook Send Types

- `SEQUENTIALLY` - Events are sent one by one in order
- `NON_SEQUENTIALLY` - Events are sent as they occur, potentially out of order

## Entity Reference

### AccountResponse

Sub-account data. Asaas only returns `apiKey` when the sub-account is created, so store it then:

```php
public ?string $object = null;
public ?string $id = null;
public ?string $name = null;
public ?string $email = null;
public ?string $loginEmail = null;
public ?string $phone = null;
public ?string $mobilePhone = null;
public ?string $address = null;
public ?string $addressNumber = null;
public ?string $complement = null;
public ?string $province = null;
public ?string $postalCode = null;
public ?string $cpfCnpj = null;
public ?string $birthDate = null;
public ?string $personType = null;
public ?string $companyType = null;
public ?string $city = null;
public ?string $state = null;
public ?string $country = null;
public ?string $tradingName = null;
public ?string $site = null;
public ?string $walletId = null;
public ?AccountNumber $accountNumber = null;
public ?CommercialInfoExpiration $commercialInfoExpiration = null;
public ?string $apiKey = null;
```

### AccountNumber

Bank account information:

```php
public ?string $agency = null;
public ?string $account = null;
public ?string $accountDigit = null;
```

## Error Handling

```php
use Leopaulo88\Asaas\Exceptions\{UnauthorizedException, AsaasException};

try {
    $status = Asaas::myAccount()->status();
    
    echo "Account status: {$status->general}\n";
    
} catch (UnauthorizedException $e) {
    echo "Authentication failed: " . $e->getMessage() . "\n";
    // Handle invalid API key or expired token
    
} catch (AsaasException $e) {
    echo "API error: " . $e->getMessage() . "\n";
    // Handle other API errors
}
```

## Best Practices

### 1. Cache the Registration Status

The status rarely changes, so consider caching it. Use one cache key per account if you work with several API keys:

```php
use Illuminate\Support\Facades\Cache;

$isApproved = Cache::remember('asaas_account_approved', 3600, function () {
    return Asaas::myAccount()->status()->general === 'APPROVED';
});
```

### 2. Check What Is Missing

```php
class AccountVerificationService
{
    public function pendingItems(): array
    {
        $status = Asaas::myAccount()->status();

        return array_keys(array_filter([
            'commercial data' => $status->commercialInfo !== 'APPROVED',
            'bank account' => $status->bankAccountInfo !== 'APPROVED',
            'documents' => $status->documentation !== 'APPROVED',
        ]));
    }
}
```

### 3. Health Check

```php
use Leopaulo88\Asaas\Exceptions\AsaasException;
use Leopaulo88\Asaas\Exceptions\UnauthorizedException;

class AccountHealthService
{
    public function check(): string
    {
        try {
            $info = Asaas::myAccount()->commercialInfo();

            return $info->commercialInfoExpiration?->isExpired ? 'commercial data expired' : 'healthy';
        } catch (UnauthorizedException $e) {
            return 'invalid API key';
        } catch (AsaasException $e) {
            return 'API error: '.$e->getMessage();
        }
    }
}
```
