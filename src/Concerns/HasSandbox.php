<?php

namespace Leopaulo88\Asaas\Concerns;

use Leopaulo88\Asaas\Resources\SandboxResource;

trait HasSandbox
{
    /**
     * Simulate payment events. Only available in the sandbox.
     */
    public function sandbox(): SandboxResource
    {
        return new SandboxResource($this->client);
    }
}
