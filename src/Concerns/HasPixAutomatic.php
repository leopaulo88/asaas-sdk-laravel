<?php

namespace Leopaulo88\Asaas\Concerns;

use Leopaulo88\Asaas\Resources\PixAutomaticResource;

trait HasPixAutomatic
{
    /**
     * Manage Pix Automático authorizations and payment instructions.
     */
    public function pixAutomatic(): PixAutomaticResource
    {
        return new PixAutomaticResource($this->client);
    }
}
