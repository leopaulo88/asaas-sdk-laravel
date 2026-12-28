<?php

namespace Leopaulo88\Asaas\Entities\MyAccount;

use Leopaulo88\Asaas\Entities\BaseResponse;
use Leopaulo88\Asaas\Entities\Common\CommercialInfoExpiration;

class CommercialInfoResponse extends BaseResponse
{
    /** APPROVED, AWAITING_ACTION_AUTHORIZATION, DENIED or PENDING. */
    public ?string $status = null;

    /** JURIDICA or FISICA. */
    public ?string $personType = null;

    public ?string $cpfCnpj = null;

    public ?string $name = null;

    public ?string $birthDate = null;

    public ?string $companyName = null;

    /** MEI, LIMITED, INDIVIDUAL or ASSOCIATION. */
    public ?string $companyType = null;

    public ?float $incomeValue = null;

    /** MEI, NATIONAL_SIMPLE, NORMAL_REGIME or UNKNOWN. */
    public ?string $taxRegime = null;

    public ?string $email = null;

    public ?string $phone = null;

    public ?string $mobilePhone = null;

    public ?string $site = null;

    public ?string $postalCode = null;

    public ?string $address = null;

    public ?string $addressNumber = null;

    public ?string $complement = null;

    public ?string $province = null;

    public ?CommercialInfoCity $city = null;

    public ?string $denialReason = null;

    public ?string $tradingName = null;

    /** @var string[]|null */
    public ?array $availableCompanyNames = null;

    public ?CommercialInfoExpiration $commercialInfoExpiration = null;
}
