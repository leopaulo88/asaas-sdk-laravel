<?php

namespace Leopaulo88\Asaas\Entities\PixAutomatic;

use Carbon\Carbon;
use Leopaulo88\Asaas\Entities\BaseEntity;

/**
 * Data to retry a refused payment instruction.
 */
class PaymentInstructionRetryCreate extends BaseEntity
{
    public function __construct(
        public ?Carbon $dueDate = null,
    ) {}

    public function dueDate(string|Carbon $dueDate): self
    {
        if (is_string($dueDate)) {
            $dueDate = Carbon::parse($dueDate);
        }

        $this->dueDate = $dueDate;

        return $this;
    }
}
