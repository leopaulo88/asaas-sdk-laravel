<?php

namespace Leopaulo88\Asaas\Entities\PixAutomatic;

use Leopaulo88\Asaas\Entities\BaseEntity;

/**
 * First payment of an authorization, made through a QR Code.
 */
class ImmediateQrCode extends BaseEntity
{
    public function __construct(
        public ?int $expirationSeconds = null,
        public ?float $originalValue = null,
        public ?string $pixKey = null,
        public ?string $description = null,
    ) {}

    public function expirationSeconds(int $expirationSeconds): self
    {
        $this->expirationSeconds = $expirationSeconds;

        return $this;
    }

    public function originalValue(float $originalValue): self
    {
        $this->originalValue = $originalValue;

        return $this;
    }

    public function pixKey(string $pixKey): self
    {
        $this->pixKey = $pixKey;

        return $this;
    }

    public function description(string $description): self
    {
        $this->description = $description;

        return $this;
    }
}
