# Pix Automático Resource

Pix Automático lets a customer authorize recurring Pix charges once. This resource manages the authorizations and the payment instructions Asaas sends to the payer's bank for each charge.

## Table of Contents

- [How It Works](#how-it-works)
- [Creating an Authorization](#creating-an-authorization)
- [Charging an Authorization](#charging-an-authorization)
- [Listing Authorizations](#listing-authorizations)
- [Finding an Authorization](#finding-an-authorization)
- [Cancelling an Authorization](#cancelling-an-authorization)
- [Payment Instructions](#payment-instructions)
- [Retrying a Refused Instruction](#retrying-a-refused-instruction)
- [Entity Reference](#entity-reference)

## How It Works

1. Create an authorization and show its QR Code to the customer.
2. The customer pays the QR Code, and the authorization becomes `ACTIVE`. Track this with the [webhook events](WEBHOOKS.md#pix-automático-events).
3. Charge each cycle. With `paymentCreationMode` `MANUAL` (default) you create the payments; with `SUBSCRIPTION`, Asaas creates them.

See the [Asaas implementation guide](https://docs.asaas.com/docs/pix-automatico-implementacao).

## Creating an Authorization

```php
use Leopaulo88\Asaas\Facades\Asaas;

$authorization = Asaas::pixAutomatic()->createAuthorization([
    'customerId' => 'cus_000005735721',
    'contractId' => 'CONTRACT-123',
    'frequency' => 'MONTHLY',
    'startDate' => '2027-02-15',
    'immediateQrCode' => [
        'expirationSeconds' => 3600,
        'originalValue' => 100.00,
        'description' => 'First payment',
    ],
    'retryPolicy' => 'ALLOW_THREE_IN_SEVEN_DAYS',
]);

echo $authorization->id;
echo $authorization->payload;      // Pix copy and paste
echo $authorization->encodedImage; // QR Code image in base64
```

`value` is required when `paymentCreationMode` is `SUBSCRIPTION`, and cannot be combined with `minLimitValue`. `retryPolicy` can only be set here: retries cannot be enabled later.

### Using Entity

```php
use Leopaulo88\Asaas\Entities\PixAutomatic\AuthorizationCreate;
use Leopaulo88\Asaas\Entities\PixAutomatic\ImmediateQrCode;

$data = AuthorizationCreate::make()
    ->customerId('cus_000005735721')
    ->contractId('CONTRACT-123')
    ->frequency('MONTHLY')
    ->startDate('2027-02-15')
    ->value(100.00)
    ->paymentCreationMode('SUBSCRIPTION')
    ->immediateQrCode(
        ImmediateQrCode::make()->expirationSeconds(3600)->originalValue(100.00)
    );

$authorization = Asaas::pixAutomatic()->createAuthorization($data);
```

## Charging an Authorization

In `MANUAL` mode, create each payment with the ID of an `ACTIVE` authorization, 2 to 10 business days before the due date:

```php
$payment = Asaas::payments()->create([
    'customer' => 'cus_000005735721',
    'billingType' => 'PIX',
    'value' => 100.00,
    'dueDate' => '2027-03-15',
    'pixAutomaticAuthorizationId' => $authorization->id,
]);
```

Without `pixAutomaticAuthorizationId`, Asaas creates a regular Pix charge. In `SUBSCRIPTION` mode, do not create the payments yourself.

## Listing Authorizations

```php
use Leopaulo88\Asaas\Entities\PixAutomatic\AuthorizationResponse;

$authorizations = Asaas::pixAutomatic()->listAuthorizations([
    'status' => 'ACTIVE',
    'customerId' => 'cus_000005735721',
    'limit' => 50,
]);

foreach ($authorizations->getDataAs(AuthorizationResponse::class) as $authorization) {
    echo "{$authorization->id}: {$authorization->status}\n";
}
```

Filters: `status`, `customerId`, `subscriptionId`, `offset` and `limit`.

> Asaas does not send an object type for these items, so `getData()` returns arrays. Use `getDataAs()` to get entities. The same applies to payment instructions.

## Finding an Authorization

```php
$authorization = Asaas::pixAutomatic()->findAuthorization($authorizationId);
```

## Cancelling an Authorization

```php
$authorization = Asaas::pixAutomatic()->cancelAuthorization($authorizationId);

echo $authorization->status; // CANCELLED
```

Instructions that are already scheduled may be cancelled too. A cancelled authorization cannot be reactivated.

## Payment Instructions

```php
use Leopaulo88\Asaas\Entities\PixAutomatic\PaymentInstructionResponse;

$instructions = Asaas::pixAutomatic()->listPaymentInstructions([
    'authorizationId' => $authorizationId,
    'status' => 'REFUSED',
]);

foreach ($instructions->getDataAs(PaymentInstructionResponse::class) as $instruction) {
    echo "{$instruction->paymentId}: {$instruction->refusalReason}\n";
}

$instruction = Asaas::pixAutomatic()->findPaymentInstruction($instructionId);
```

Filters: `authorizationId`, `customerId`, `paymentId` and `status`.

## Retrying a Refused Instruction

```php
$retry = Asaas::pixAutomatic()->retryPaymentInstruction($instructionId, [
    'dueDate' => '2027-03-18',
]);

echo $retry->purpose;      // RETRY_AFTER_DUE_DATE
echo $retry->retryAttempt; // 1
```

Use the ID of the original refused instruction. With `ALLOW_THREE_IN_SEVEN_DAYS`, Asaas accepts up to 3 retries on different dates within 7 calendar days of the original due date, requested at least one day ahead. The date must also be before the next cycle, which matters most for `WEEKLY` authorizations. Requests outside these rules throw `BadRequestException`. Wait for the result of one retry before creating the next.

## Entity Reference

### AuthorizationCreate

| Property | Type | Required | Notes |
|---|---|---|---|
| `customerId` | string | Yes | |
| `contractId` | string | Yes | Identifies the contract in your system |
| `frequency` | string | Yes | `WEEKLY`, `MONTHLY`, `QUARTERLY`, `SEMIANNUALLY`, `ANNUALLY` |
| `startDate` | Carbon | Yes | |
| `immediateQrCode` | ImmediateQrCode | Yes | First payment |
| `finishDate` | Carbon | No | Leave empty for an indefinite period |
| `value` | float | With `SUBSCRIPTION` | Fixed amount of each charge |
| `minLimitValue` | float | No | Lowest maximum amount the payer may set. Cannot be combined with `value` |
| `description` | string | No | |
| `paymentCreationMode` | string | No | `MANUAL` (default) or `SUBSCRIPTION` |
| `retryPolicy` | string | No | `ALLOW_THREE_IN_SEVEN_DAYS` or `NOT_ALLOWED` |

### ImmediateQrCode

| Property | Type | Required |
|---|---|---|
| `expirationSeconds` | int | Yes |
| `originalValue` | float | Yes |
| `pixKey` | string | No |
| `description` | string | No |

### PaymentInstructionRetryCreate

| Property | Type | Required |
|---|---|---|
| `dueDate` | Carbon | Yes |

### AuthorizationResponse

`id`, `status`, `customerId`, `contractId`, `description`, `frequency`, `startDate`, `finishDate`, `value`, `minLimitValue`, `endToEndIdentifier`, `originType`, `subscriptionId`, `paymentCreationMode`, `retryPolicy`, `payload`, `encodedImage`, `immediateQrCode` (`conciliationIdentifier`, `expirationDate`), `cancellationDate`, `cancellationReason`.

Status: `CREATED`, `ACTIVE`, `CANCELLED`, `REFUSED`, `EXPIRED`.

### PaymentInstructionResponse

`id`, `endToEndIdentifier`, `authorization` (`id`, `endToEndIdentifier`, `customerId`), `dueDate`, `status`, `paymentId`, `purpose`, `refusalReason`, `retryAttempt`.

Status: `AWAITING_REQUEST`, `SCHEDULED`, `DONE`, `CANCELLED`, `REFUSED`.
