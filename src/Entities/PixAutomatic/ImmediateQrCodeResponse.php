<?php

namespace Leopaulo88\Asaas\Entities\PixAutomatic;

use Carbon\Carbon;
use Leopaulo88\Asaas\Entities\BaseResponse;

/**
 * QR Code data of the first payment of an authorization.
 */
class ImmediateQrCodeResponse extends BaseResponse
{
    public ?string $conciliationIdentifier = null;

    public ?Carbon $expirationDate = null;
}
