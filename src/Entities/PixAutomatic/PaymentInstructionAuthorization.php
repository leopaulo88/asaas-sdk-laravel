<?php

namespace Leopaulo88\Asaas\Entities\PixAutomatic;

use Leopaulo88\Asaas\Entities\BaseResponse;

/**
 * Summary of the authorization a payment instruction belongs to.
 */
class PaymentInstructionAuthorization extends BaseResponse
{
    public ?string $id = null;

    public ?string $endToEndIdentifier = null;

    public ?string $customerId = null;
}
