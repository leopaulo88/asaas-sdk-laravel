<?php

namespace Leopaulo88\Asaas\Entities\PixAutomatic;

use Carbon\Carbon;
use Leopaulo88\Asaas\Entities\BaseResponse;

/**
 * Payment instruction sent to the payer's bank for a charge.
 */
class PaymentInstructionResponse extends BaseResponse
{
    public ?string $id = null;

    public ?string $endToEndIdentifier = null;

    public ?PaymentInstructionAuthorization $authorization = null;

    public ?Carbon $dueDate = null;

    public ?string $status = null;

    public ?string $paymentId = null;

    public ?string $purpose = null;

    public ?string $refusalReason = null;

    public ?int $retryAttempt = null;
}
