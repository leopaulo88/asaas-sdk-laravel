<?php

namespace Leopaulo88\Asaas\Entities\PixAutomatic;

use Carbon\Carbon;
use Leopaulo88\Asaas\Entities\BaseResponse;

/**
 * Pix Automático authorization.
 */
class AuthorizationResponse extends BaseResponse
{
    public ?string $id = null;

    public ?string $status = null;

    public ?string $customerId = null;

    public ?string $contractId = null;

    public ?string $description = null;

    public ?string $frequency = null;

    public ?Carbon $startDate = null;

    public ?Carbon $finishDate = null;

    public ?float $value = null;

    public ?float $minLimitValue = null;

    public ?string $endToEndIdentifier = null;

    public ?string $originType = null;

    public ?string $subscriptionId = null;

    public ?string $paymentCreationMode = null;

    public ?string $retryPolicy = null;

    public ?string $payload = null;

    public ?string $encodedImage = null;

    public ?ImmediateQrCodeResponse $immediateQrCode = null;

    public ?Carbon $cancellationDate = null;

    public ?string $cancellationReason = null;
}
