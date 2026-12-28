<?php

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Leopaulo88\Asaas\Asaas;
use Leopaulo88\Asaas\Entities\MyAccount\CommercialInfoCity;
use Leopaulo88\Asaas\Entities\MyAccount\CommercialInfoResponse;
use Leopaulo88\Asaas\Entities\MyAccount\CommercialInfoUpdate;
use Leopaulo88\Asaas\Exceptions\AsaasException;

beforeEach(function () {
    $this->asaas = new Asaas('test_api_key', 'sandbox');
});

function commercialInfoPayload(array $overrides = []): array
{
    return [
        'status' => 'APPROVED',
        'personType' => 'JURIDICA',
        'cpfCnpj' => '66625514000140',
        'companyName' => 'ACME LTDA',
        'companyType' => 'LIMITED',
        'incomeValue' => 25000.5,
        'city' => ['object' => 'city', 'id' => 1, 'name' => 'Joinville', 'state' => 'SC'],
        'availableCompanyNames' => ['ACME LTDA', 'ACME'],
        'commercialInfoExpiration' => ['isExpired' => true, 'scheduledDate' => '2026-05-05 00:00:00'],
        ...$overrides,
    ];
}

it('retrieves the commercial info and its expiration', function () {
    Http::fake(['*/myAccount/commercialInfo/' => Http::response(commercialInfoPayload())]);

    $info = $this->asaas->myAccount()->commercialInfo();

    expect($info)->toBeInstanceOf(CommercialInfoResponse::class)
        ->and($info->incomeValue)->toBe(25000.5)
        ->and($info->city)->toBeInstanceOf(CommercialInfoCity::class)
        ->and($info->city->state)->toBe('SC')
        ->and($info->availableCompanyNames)->toBe(['ACME LTDA', 'ACME'])
        ->and($info->commercialInfoExpiration->isExpired)->toBeTrue()
        ->and($info->commercialInfoExpiration->scheduledDate->format('Y-m-d'))->toBe('2026-05-05');

    Http::assertSent(fn (Request $request) => $request->method() === 'GET' && $request->body() === '');
});

it('sends the commercial info to be confirmed', function (array|CommercialInfoUpdate $data) {
    Http::fake(['*/myAccount/commercialInfo/' => Http::response(commercialInfoPayload([
        'commercialInfoExpiration' => ['isExpired' => false, 'scheduledDate' => '2027-05-05 00:00:00'],
    ]))]);

    $info = $this->asaas->myAccount()->updateCommercialInfo($data);

    expect($info->commercialInfoExpiration->isExpired)->toBeFalse();

    Http::assertSent(fn (Request $request) => $request->method() === 'POST'
        && $request->data() === ['personType' => 'JURIDICA', 'incomeValue' => 25000.5]);
})->with([
    'array' => [['personType' => 'JURIDICA', 'incomeValue' => 25000.5]],
    'entity' => [fn () => CommercialInfoUpdate::make()->personType('JURIDICA')->incomeValue(25000.5)],
]);

it('keeps the status code when the account is blocked by expired data', function () {
    Http::fake(['*/myAccount/status' => Http::response(['errors' => [['code' => 'forbidden', 'description' => 'Expired']]], 403)]);

    $this->asaas->myAccount()->status();
})->throws(AsaasException::class, 'Expired', 403);
