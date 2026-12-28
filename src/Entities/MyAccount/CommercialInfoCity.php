<?php

namespace Leopaulo88\Asaas\Entities\MyAccount;

use Leopaulo88\Asaas\Entities\BaseEntity;

class CommercialInfoCity extends BaseEntity
{
    public ?int $id = null;

    public ?string $ibgeCode = null;

    public ?string $name = null;

    public ?string $districtCode = null;

    public ?string $district = null;

    public ?string $state = null;
}
