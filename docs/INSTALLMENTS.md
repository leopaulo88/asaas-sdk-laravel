# Installment Resource

The `InstallmentResource` provides methods for creating and managing installment payments through the Asaas API. Installments allow you to split payments into multiple charges, making it easier for customers to pay larger amounts over time.

## Quick Start

```php
use Leopaulo88\Asaas\Facades\Asaas;

// Create an installment
$installment = Asaas::installments()->create([
    'customer' => 'cus_000005492944',
    'billingType' => 'CREDIT_CARD',
    'installmentCount' => 5,
    'value' => 100.00, // value of each installment
    'dueDate' => '2025-01-15',
    'description' => 'Compra parcelada em 5x'
]);
```

## Available Methods

### Create Installment

Create a new installment payment.

```php
use Leopaulo88\Asaas\Entities\Installment\InstallmentCreate;

// Using array
$installment = Asaas::installments()->create([
    'customer' => 'cus_000005492944',
    'billingType' => 'CREDIT_CARD',
    'installmentCount' => 5,
    'value' => 100.00, // value of each installment
    'description' => 'Produto X parcelado',
    'dueDate' => '2024-01-15',
    'creditCard' => [
        'holderName' => 'João Silva',
        'number' => '4111111111111111',
        'expiryMonth' => '12',
        'expiryYear' => '2028',
        'ccv' => '123'
    ],
    'creditCardHolderInfo' => [
        'name' => 'João Silva',
        'email' => 'joao@example.com',
        'cpfCnpj' => '12345678901',
        'postalCode' => '01310-100',
        'addressNumber' => '123',
        'phone' => '11987654321'
    ],
    'remoteIp' => '203.0.113.1' // IP of the customer, not of your server
]);

// Using entity
$installmentData = InstallmentCreate::make()
    ->customer('cus_000005492944')
    ->billingType('BOLETO')
    ->installmentCount(5)
    ->totalValue(500.00) // or value() with the value of each installment
    ->dueDate('2025-01-15')
    ->description('Produto X parcelado');

$installment = Asaas::installments()->create($installmentData);
```

#### Splits and External Reference

```php
$installment = Asaas::installments()->create([
    'customer' => 'cus_000005492944',
    'billingType' => 'BOLETO',
    'installmentCount' => 5,
    'value' => 100.00,
    'dueDate' => '2025-01-15',
    'split' => [
        ['walletId' => 'wal_000001234567', 'percentualValue' => 30.0]
    ],
    'externalReference' => 'order_001'
]);
```

The SDK sends these fields as `splits` and `paymentExternalReference`, the names this endpoint expects. You can also use those names in the array; they win if you send both.

### List Installments

Retrieve a paginated list of installments.

```php
// List all installments
$installments = Asaas::installments()->list();

// List with pagination
$installments = Asaas::installments()->list([
    'offset' => 0,
    'limit' => 20
]);

// Access results
foreach ($installments->getData() as $installment) {
    echo "Installment ID: {$installment->id}\n";
    echo "Value: R$ {$installment->value}\n";
    echo "Installments: {$installment->installmentCount}\n";
}

echo "Total: {$installments->totalCount}\n";
```

### Find Installment

Retrieve a specific installment by its ID.

```php
$installment = Asaas::installments()->find('ins_000000123456');

echo "Customer: {$installment->customer}\n";
echo "Total Value: R$ {$installment->value}\n";
echo "Installments: {$installment->installmentCount}\n";
echo "Value of each: R$ {$installment->paymentValue}\n";
```

### Remove Installment

Delete an installment (only possible if no payments have been processed).

```php
$deleted = Asaas::installments()->remove('ins_000000123456');

if ($deleted->deleted) {
    echo "Installment successfully deleted\n";
}
```

### List Payments of Installment

Retrieve all payments associated with a specific installment.

```php
// List all payments
$payments = Asaas::installments()->listPayments('ins_000000123456');

// List with filters
$payments = Asaas::installments()->listPayments('ins_000000123456', [
    'status' => 'CONFIRMED'
]);

foreach ($payments->getData() as $payment) {
    echo "Payment ID: {$payment->id}\n";
    echo "Due Date: {$payment->dueDate}\n";
    echo "Value: R$ {$payment->value}\n";
    echo "Status: {$payment->status}\n";
}
```

### Refund Installment

Process a refund for an installment.

```php
$refundedInstallment = Asaas::installments()->refund('ins_000000123456');

foreach ($refundedInstallment->refunds ?? [] as $refund) {
    echo "Refund: {$refund->value} - {$refund->status}\n";
}
```

### Update Payment Splits

Update the payment splitting configuration for an installment.

```php
use Leopaulo88\Asaas\Entities\Common\Split;

$splits = [
    Split::make()
        ->walletId('wal_000001234567')
        ->fixedValue(50.00),
    Split::make()
        ->walletId('wal_000007654321')
        ->percentualValue(30.0)
];

$updatedSplits = Asaas::installments()->updateSplits('ins_000000123456', $splits);

foreach ($updatedSplits as $split) {
    echo "Wallet: {$split->walletId}\n";
    echo "Status: {$split->status}\n";
}
```

To link a split to a specific installment, set `installmentNumber`. It also works in the `split` of a new installment, and cannot be combined with `totalFixedValue`:

```php
$updatedSplits = Asaas::installments()->updateSplits('ins_000000123456', [
    ['walletId' => 'wal_000001234567', 'fixedValue' => 50.00, 'installmentNumber' => 2]
]);
```

## Installment Entities

### InstallmentCreate

Entity for creating new installments:

```php
use Leopaulo88\Asaas\Entities\Installment\InstallmentCreate;
use Leopaulo88\Asaas\Entities\Common\CreditCard;
use Leopaulo88\Asaas\Entities\Common\CreditCardHolderInfo;

$installment = InstallmentCreate::make()
    ->customer('cus_000005492944')
    ->billingType('CREDIT_CARD')
    ->installmentCount(10)
    ->value(100.00) // value of each installment
    ->description('Compra parcelada')
    ->dueDate('2024-01-15')
    ->creditCard(
        CreditCard::make()
            ->holderName('João Silva')
            ->number('4111111111111111')
            ->expiryMonth('12')
            ->expiryYear('2028')
            ->ccv('123')
    )
    ->creditCardHolderInfo(
        CreditCardHolderInfo::make()
            ->name('João Silva')
            ->email('joao@example.com')
            ->cpfCnpj('12345678901')
            ->postalCode('01310-100')
            ->addressNumber('123')
            ->phone('11987654321')
    )
    ->remoteIp('203.0.113.1');
```

### InstallmentResponse

Response entity containing installment information:

```php
public ?string $object = null;
public ?string $id = null;
public ?float $value = null;
public ?float $netValue = null;
public ?float $paymentValue = null;
public ?int $installmentCount = null;
public ?string $billingType = null;
public ?Carbon $paymentDate = null;
public ?string $description = null;
public ?int $expirationDay = null;
public ?Carbon $dateCreated = null;
public ?string $customer = null;
public ?string $paymentLink = null;
public ?string $checkoutSession = null;
public ?string $transactionReceiptUrl = null;
public ?Chargeback $chargeback = null;
public ?CreditCardTokenResponse $creditCard = null;
public ?bool $deleted = null;
public ?array $refunds = null; // Refund[]
```

## Billing Types

Supported billing types for installments:

- `CREDIT_CARD` - Credit card payments
- `BOLETO` - Bank slip payments
- `PIX` - PIX payments

## Payment Status

An installment has no status of its own. Each of its payments has one:

- `PENDING` - Awaiting payment
- `RECEIVED` - Payment received
- `CONFIRMED` - Payment confirmed
- `OVERDUE` - Payment overdue
- `REFUNDED` - Payment refunded
- `RECEIVED_IN_CASH` - Received in cash
- `REFUND_REQUESTED` - Refund requested
- `REFUND_IN_PROGRESS` - Refund in progress
- `CHARGEBACK_REQUESTED` - Chargeback requested
- `CHARGEBACK_DISPUTE` - Chargeback in dispute
- `AWAITING_CHARGEBACK_REVERSAL` - Awaiting chargeback reversal

## Query Parameters

### List Installments Parameters

- `offset` (int) - Starting element for pagination (default: 0)
- `limit` (int) - Number of elements to return, max 100 (default: 10)

### List Payments Parameters

- `status` (string) - Filter payments by status

## Error Handling

```php
use Leopaulo88\Asaas\Exceptions\{
    BadRequestException,
    NotFoundException,
    UnauthorizedException
};

try {
    $installment = Asaas::installments()->create($data);
} catch (BadRequestException $e) {
    // Handle validation errors
    foreach ($e->getData()['errors'] ?? [] as $error) {
        echo "Error: {$error['description']}\n";
    }
} catch (NotFoundException $e) {
    echo "Installment not found\n";
} catch (UnauthorizedException $e) {
    echo "Invalid API key or permissions\n";
}
```

## Best Practices

### 1. Validate Data Before Creating

```php
// Always validate required fields
$requiredFields = ['customer', 'billingType', 'dueDate', 'installmentCount'];
foreach ($requiredFields as $field) {
    if (empty($data[$field])) {
        throw new InvalidArgumentException("Field {$field} is required");
    }
}
```

### 2. Handle Credit Card Data Securely

```php
// Never log or store credit card information
$installment = Asaas::installments()->create([
    'customer' => $customerId,
    'billingType' => 'CREDIT_CARD',
    'totalValue' => $totalValue,
    'installmentCount' => $installments,
    'dueDate' => $dueDate,
    'creditCard' => $creditCardData, // Make sure this comes from a secure source
    'creditCardHolderInfo' => $holderInfo
]);

// Clear sensitive data after use
unset($creditCardData, $holderInfo);
```

### 3. Monitor the Payments

```php
// Check the payments of an installment
$payments = Asaas::installments()->listPayments($installmentId);

foreach ($payments->getData() as $payment) {
    switch ($payment->status) {
        case 'PENDING':
            // Send payment reminder
            break;
        case 'OVERDUE':
            // Handle overdue payment
            break;
        case 'RECEIVED':
            // Process successful payment
            break;
    }
}
```

### 4. Use Pagination for Large Lists

```php
$offset = 0;
$limit = 100;

do {
    $installments = Asaas::installments()->list([
        'offset' => $offset,
        'limit' => $limit
    ]);
    
    foreach ($installments->getData() as $installment) {
        // Process installment
    }
    
    $offset += $limit;
} while ($installments->hasMore());
```

## Related Documentation

- [Payment Resource](PAYMENTS.md) - For individual payment management
- [Customer Resource](CUSTOMERS.md) - For customer management
- [Entity Reference](ENTITIES.md) - Complete entity documentation
- [Error Handling](ERROR_HANDLING.md) - Error handling guide
