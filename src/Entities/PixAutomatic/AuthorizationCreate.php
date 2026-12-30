<?php

namespace Leopaulo88\Asaas\Entities\PixAutomatic;

use Carbon\Carbon;
use Leopaulo88\Asaas\Entities\BaseEntity;

/**
 * Data to create a Pix Automático authorization.
 */
class AuthorizationCreate extends BaseEntity
{
    public function __construct(
        public ?string $customerId = null,
        public ?string $contractId = null,
        /** WEEKLY, MONTHLY, QUARTERLY, SEMIANNUALLY or ANNUALLY */
        public ?string $frequency = null,
        public ?Carbon $startDate = null,
        /** Leave empty for an indefinite period */
        public ?Carbon $finishDate = null,
        /** First payment, which the payer uses to authorize the recurrence */
        public ?ImmediateQrCode $immediateQrCode = null,
        /** Fixed amount of each charge. Required when paymentCreationMode is SUBSCRIPTION */
        public ?float $value = null,
        /** Lowest maximum amount the payer may set. Cannot be combined with value */
        public ?float $minLimitValue = null,
        public ?string $description = null,
        /** MANUAL (default) or SUBSCRIPTION */
        public ?string $paymentCreationMode = null,
        /** ALLOW_THREE_IN_SEVEN_DAYS or NOT_ALLOWED. It cannot be changed after the authorization is created */
        public ?string $retryPolicy = null,
    ) {}

    public function customerId(string $customerId): self
    {
        $this->customerId = $customerId;

        return $this;
    }

    public function contractId(string $contractId): self
    {
        $this->contractId = $contractId;

        return $this;
    }

    public function frequency(string $frequency): self
    {
        $this->frequency = $frequency;

        return $this;
    }

    public function startDate(string|Carbon $startDate): self
    {
        if (is_string($startDate)) {
            $startDate = Carbon::parse($startDate);
        }

        $this->startDate = $startDate;

        return $this;
    }

    public function finishDate(string|Carbon $finishDate): self
    {
        if (is_string($finishDate)) {
            $finishDate = Carbon::parse($finishDate);
        }

        $this->finishDate = $finishDate;

        return $this;
    }

    public function immediateQrCode(array|ImmediateQrCode $immediateQrCode): self
    {
        if (is_array($immediateQrCode)) {
            $immediateQrCode = ImmediateQrCode::fromArray($immediateQrCode);
        }

        $this->immediateQrCode = $immediateQrCode;

        return $this;
    }

    public function value(float $value): self
    {
        $this->value = $value;

        return $this;
    }

    public function minLimitValue(float $minLimitValue): self
    {
        $this->minLimitValue = $minLimitValue;

        return $this;
    }

    public function description(string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function paymentCreationMode(string $paymentCreationMode): self
    {
        $this->paymentCreationMode = $paymentCreationMode;

        return $this;
    }

    public function retryPolicy(string $retryPolicy): self
    {
        $this->retryPolicy = $retryPolicy;

        return $this;
    }
}
