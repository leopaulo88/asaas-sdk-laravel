<?php

namespace Leopaulo88\Asaas\Resources;

use Leopaulo88\Asaas\Entities\Payment\PaymentResponse;
use Leopaulo88\Asaas\Exceptions\InvalidEnvironmentException;

/**
 * Simulations that Asaas only offers in the sandbox. Outside it every method throws
 * InvalidEnvironmentException without calling the API.
 */
class SandboxResource extends BaseResource
{
    /**
     * Confirm the payment of a charge.
     *
     * @see https://docs.asaas.com/reference/confirm-payment
     */
    public function confirmPayment(string $id): PaymentResponse
    {
        return $this->simulate("/sandbox/payment/{$id}/confirm");
    }

    /**
     * Force a charge to become overdue.
     *
     * @see https://docs.asaas.com/reference/force-expire
     */
    public function forceOverdue(string $id): PaymentResponse
    {
        return $this->simulate("/sandbox/payment/{$id}/overdue");
    }

    /**
     * Confirm the pending refund of a bank slip or Pix charge.
     *
     * @see https://docs.asaas.com/reference/confirm-refund
     */
    public function confirmRefund(string $id): PaymentResponse
    {
        return $this->simulate("/sandbox/payment/{$id}/refund/confirm");
    }

    /**
     * Fail the pending refund of a bank slip or Pix charge. A bank slip refund remains pending;
     * a Pix refund is cancelled.
     *
     * @see https://docs.asaas.com/reference/fail-refund
     */
    public function failRefund(string $id): PaymentResponse
    {
        return $this->simulate("/sandbox/payment/{$id}/refund/fail");
    }

    private function simulate(string $endpoint): PaymentResponse
    {
        if (! $this->client->isSandbox()) {
            throw InvalidEnvironmentException::sandboxOnly();
        }

        return $this->post($endpoint);
    }
}
