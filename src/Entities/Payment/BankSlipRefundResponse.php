<?php

namespace Leopaulo88\Asaas\Entities\Payment;

use Leopaulo88\Asaas\Entities\BaseResponse;

/**
 * Holds the link where the customer informs the bank account that receives the refund.
 */
class BankSlipRefundResponse extends BaseResponse
{
    public ?string $requestUrl = null;
}
