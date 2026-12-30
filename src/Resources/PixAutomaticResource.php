<?php

namespace Leopaulo88\Asaas\Resources;

use Leopaulo88\Asaas\Entities\List\ListResponse;
use Leopaulo88\Asaas\Entities\PixAutomatic\AuthorizationCreate;
use Leopaulo88\Asaas\Entities\PixAutomatic\AuthorizationResponse;
use Leopaulo88\Asaas\Entities\PixAutomatic\PaymentInstructionResponse;
use Leopaulo88\Asaas\Entities\PixAutomatic\PaymentInstructionRetryCreate;

/**
 * Pix Automático: recurring Pix charges that the payer authorizes once.
 */
class PixAutomaticResource extends BaseResource
{
    /**
     * Create an authorization and the QR Code of its first payment. It becomes ACTIVE after the payer
     * completes that payment.
     *
     * @see https://docs.asaas.com/reference/create-an-automatic-pix-authorization
     */
    public function createAuthorization(array|AuthorizationCreate $data): AuthorizationResponse
    {
        if (is_array($data)) {
            $data = AuthorizationCreate::fromArray($data);
        }

        $res = $this->post('/pix/automatic/authorizations', $data->toArray());

        return AuthorizationResponse::fromArray($res);
    }

    /**
     * List authorizations. The items have no object type: use getDataAs(AuthorizationResponse::class) to get entities.
     *
     * @see https://docs.asaas.com/reference/list-automatic-pix-authorizations
     *
     * Available parameters in $params:
     * - offset (int): List starting element
     * - limit (int ≤ 100): Number of list elements (max: 100)
     * - status (string): CREATED, ACTIVE, CANCELLED, REFUSED or EXPIRED
     * - customerId (string): Filter by unique customer identifier
     * - subscriptionId (string): Filter by unique linked subscription identifier
     */
    public function listAuthorizations(array $params = []): ListResponse
    {
        return $this->get('/pix/automatic/authorizations', $params);
    }

    /**
     * Retrieve a single authorization by ID.
     *
     * @see https://docs.asaas.com/reference/retrieve-a-single-automatic-pix-authorization
     */
    public function findAuthorization(string $id): AuthorizationResponse
    {
        $res = $this->get("/pix/automatic/authorizations/{$id}");

        return AuthorizationResponse::fromArray($res);
    }

    /**
     * Cancel an authorization. Payment instructions already scheduled may be cancelled too.
     *
     * @see https://docs.asaas.com/reference/cancel-an-automatic-pix-authorization
     */
    public function cancelAuthorization(string $id): AuthorizationResponse
    {
        $res = $this->delete("/pix/automatic/authorizations/{$id}");

        return AuthorizationResponse::fromArray($res);
    }

    /**
     * List payment instructions. The items have no object type: use getDataAs(PaymentInstructionResponse::class)
     * to get entities.
     *
     * @see https://docs.asaas.com/reference/list-automatic-pix-payment-instructions
     *
     * Available parameters in $params:
     * - authorizationId (string): Filter by the authorization of the instruction
     * - customerId (string): Filter by unique customer identifier
     * - paymentId (string): Filter by unique payment identifier
     * - status (string): AWAITING_REQUEST, SCHEDULED, DONE, CANCELLED or REFUSED
     */
    public function listPaymentInstructions(array $params = []): ListResponse
    {
        return $this->get('/pix/automatic/paymentInstructions', $params);
    }

    /**
     * Retrieve a single payment instruction by ID.
     *
     * @see https://docs.asaas.com/reference/retrieve-a-single-automatic-pix-payment-instruction
     */
    public function findPaymentInstruction(string $id): PaymentInstructionResponse
    {
        $res = $this->get("/pix/automatic/paymentInstructions/{$id}");

        return PaymentInstructionResponse::fromArray($res);
    }

    /**
     * Retry a refused payment instruction on a new due date. The authorization must allow retries.
     *
     * @see https://docs.asaas.com/reference/create-automatic-pix-payment-instruction-retry
     *
     * @param  string  $id  The identifier of the original refused instruction.
     * @return PaymentInstructionResponse The new instruction created for the retry.
     */
    public function retryPaymentInstruction(string $id, array|PaymentInstructionRetryCreate $data): PaymentInstructionResponse
    {
        if (is_array($data)) {
            $data = PaymentInstructionRetryCreate::fromArray($data);
        }

        $res = $this->post("/pix/automatic/paymentInstructions/{$id}/retries", $data->toArray());

        return PaymentInstructionResponse::fromArray($res);
    }
}
