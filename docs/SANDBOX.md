# Sandbox Resource

The Sandbox Resource simulates events so you can test your integration without waiting for them. No real money is moved.

These actions only exist in the sandbox. When the URL of the current environment is not an Asaas sandbox one, every method throws `InvalidEnvironmentException` without calling the API.

```php
use Leopaulo88\Asaas\Facades\Asaas;

// Confirm the payment of a charge
$payment = Asaas::sandbox()->confirmPayment('pay_123456789');

// Force a charge to become overdue
$payment = Asaas::sandbox()->forceOverdue('pay_123456789');

// Confirm the pending refund of a bank slip or Pix charge
$payment = Asaas::sandbox()->confirmRefund('pay_123456789');

// Fail the pending refund of a bank slip or Pix charge
$payment = Asaas::sandbox()->failRefund('pay_123456789');
```

Every method returns a `PaymentResponse`.

After `failRefund()`, a bank slip refund remains pending, while a Pix refund is cancelled.
