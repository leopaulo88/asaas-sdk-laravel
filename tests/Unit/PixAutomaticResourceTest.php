<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Leopaulo88\Asaas\Asaas;
use Leopaulo88\Asaas\Entities\List\ListResponse;
use Leopaulo88\Asaas\Entities\PixAutomatic\AuthorizationCreate;
use Leopaulo88\Asaas\Entities\PixAutomatic\AuthorizationResponse;
use Leopaulo88\Asaas\Entities\PixAutomatic\ImmediateQrCode;
use Leopaulo88\Asaas\Entities\PixAutomatic\PaymentInstructionResponse;
use Leopaulo88\Asaas\Entities\PixAutomatic\PaymentInstructionRetryCreate;
use Leopaulo88\Asaas\Exceptions\BadRequestException;
use Leopaulo88\Asaas\Resources\PixAutomaticResource;

const PIX_AUTOMATIC_URL = 'https://sandbox.asaas.com/api/v3/pix/automatic';

function authorizationPayload(array $overrides = []): array
{
    return array_merge([
        'id' => 'a33047b1-fb19-4b68-9373-a7ba8a8162aa',
        'minLimitValue' => 50,
        'cancellationDate' => null,
        'cancellationReason' => null,
        'contractId' => 'CONTRACT-123',
        'customerId' => 'cus_000005735721',
        'description' => 'Streaming',
        'finishDate' => '2027-12-31',
        'frequency' => 'MONTHLY',
        'endToEndIdentifier' => 'RR1234567820240115abcdefghijk',
        'startDate' => '2027-01-31',
        'status' => 'CREATED',
        'value' => 100,
        'payload' => '00020101',
        'encodedImage' => 'iVBORw0KGgo=',
        'immediateQrCode' => [
            'conciliationIdentifier' => 'E12345678202401011234567890123456',
            'expirationDate' => '2027-01-01 12:00:00',
        ],
        'originType' => 'IMMEDIATE_PAYMENT_AND_RECURRING_QR_CODE',
        'subscriptionId' => 'sub_000005735721',
        'paymentCreationMode' => 'SUBSCRIPTION',
        'retryPolicy' => 'ALLOW_THREE_IN_SEVEN_DAYS',
    ], $overrides);
}

function instructionPayload(array $overrides = []): array
{
    return array_merge([
        'id' => 'cbfdf6ef-9bd8-48ba-b8cd-efd61a9f614c',
        'endToEndIdentifier' => 'E00416968202111161635q5bk0brYk2C',
        'authorization' => [
            'id' => 'a33047b1-fb19-4b68-9373-a7ba8a8162aa',
            'endToEndIdentifier' => 'RR1234567820240115abcdefghijk',
            'customerId' => 'cus_000005735721',
        ],
        'dueDate' => '2027-01-31',
        'status' => 'REFUSED',
        'paymentId' => 'pay_tsp88gie3b5e6o2p',
        'purpose' => 'SCHEDULE',
        'refusalReason' => 'INSUFFICIENT_BALANCE',
        'retryAttempt' => null,
    ], $overrides);
}

function pixAutomaticListPayload(array $data): array
{
    return [
        'object' => 'list',
        'hasMore' => false,
        'totalCount' => count($data),
        'limit' => 10,
        'offset' => 0,
        'data' => $data,
    ];
}

beforeEach(function () {
    Http::preventStrayRequests();

    $this->resource = (new Asaas('test_api_key', 'sandbox'))->pixAutomatic();
});

describe('PixAutomaticResource', function () {

    it('is exposed by the main class', function () {
        expect($this->resource)->toBeInstanceOf(PixAutomaticResource::class);
    });

    describe('authorizations', function () {

        it('creates an authorization from an array with every documented field', function (array $amount) {
            Http::fake([PIX_AUTOMATIC_URL.'/authorizations' => Http::response(authorizationPayload())]);

            $data = [
                'frequency' => 'MONTHLY',
                'contractId' => 'CONTRACT-123',
                'startDate' => '2027-01-31',
                'finishDate' => '2027-12-31',
                ...$amount,
                'description' => 'Streaming',
                'customerId' => 'cus_000005735721',
                'immediateQrCode' => [
                    'pixKey' => 'b6295ee1-f054-47d1-9e90-ee57b74f60d9',
                    'expirationSeconds' => 3600,
                    'originalValue' => 99.9,
                    'description' => 'Fee',
                ],
                'retryPolicy' => 'ALLOW_THREE_IN_SEVEN_DAYS',
            ];

            $result = $this->resource->createAuthorization($data);

            expect($result)->toBeInstanceOf(AuthorizationResponse::class)
                ->and($result->startDate)->toBeInstanceOf(Carbon::class)
                ->and($result->immediateQrCode->conciliationIdentifier)->toBe('E12345678202401011234567890123456')
                ->and($result->immediateQrCode->expirationDate->format('Y-m-d H:i:s'))->toBe('2027-01-01 12:00:00');

            // Every field returned by the API must be mapped
            foreach (authorizationPayload() as $field => $value) {
                if ($value !== null) {
                    expect($result->{$field})->not->toBeNull();
                }
            }

            Http::assertSent(function ($request) use ($data) {
                expect($request->data())->toEqualCanonicalizing($data)
                    ->and($request['startDate'])->toBe('2027-01-31')
                    ->and($request['immediateQrCode'])->toEqual($data['immediateQrCode']);

                return $request->method() === 'POST' && $request->url() === PIX_AUTOMATIC_URL.'/authorizations';
            });
        })->with([
            'fixed amount' => [['value' => 100.5, 'paymentCreationMode' => 'SUBSCRIPTION']],
            'variable amount' => [['minLimitValue' => 50.5, 'paymentCreationMode' => 'MANUAL']],
        ]);

        it('creates an authorization from an entity and omits empty fields', function () {
            Http::fake([PIX_AUTOMATIC_URL.'/authorizations' => Http::response(authorizationPayload())]);

            $this->resource->createAuthorization(
                AuthorizationCreate::make()
                    ->customerId('cus_1')
                    ->contractId('CONTRACT-123')
                    ->frequency('MONTHLY')
                    ->startDate('2027-01-31')
                    ->immediateQrCode(ImmediateQrCode::make()->expirationSeconds(3600)->originalValue(10.5))
            );

            Http::assertSent(fn ($request) => $request->data() == [
                'customerId' => 'cus_1',
                'contractId' => 'CONTRACT-123',
                'frequency' => 'MONTHLY',
                'startDate' => '2027-01-31',
                'immediateQrCode' => ['expirationSeconds' => 3600, 'originalValue' => 10.5],
            ]);
        });

        it('throws BadRequestException when the API rejects the data', function () {
            Http::fake([PIX_AUTOMATIC_URL.'/authorizations' => Http::response([
                'errors' => [['code' => 'invalid_value', 'description' => 'O campo value é obrigatório.']],
            ], 400)]);

            $this->resource->createAuthorization(['paymentCreationMode' => 'SUBSCRIPTION']);
        })->throws(BadRequestException::class, 'O campo value é obrigatório.');

        it('lists authorizations with filters', function () {
            Http::fake([PIX_AUTOMATIC_URL.'/authorizations*' => Http::response(pixAutomaticListPayload([authorizationPayload()]))]);

            $result = $this->resource->listAuthorizations(['status' => 'ACTIVE', 'customerId' => 'cus_1']);

            expect($result)->toBeInstanceOf(ListResponse::class)
                ->and($result->getDataAs(AuthorizationResponse::class)->first()->contractId)->toBe('CONTRACT-123');

            Http::assertSent(fn ($request) => $request->method() === 'GET'
                && $request->url() === PIX_AUTOMATIC_URL.'/authorizations?status=ACTIVE&customerId=cus_1');
        });

        it('finds an authorization', function () {
            Http::fake([PIX_AUTOMATIC_URL.'/authorizations/auth_1' => Http::response(authorizationPayload(['status' => 'ACTIVE']))]);

            expect($this->resource->findAuthorization('auth_1')->status)->toBe('ACTIVE');

            Http::assertSent(fn ($request) => $request->method() === 'GET');
        });

        it('cancels an authorization', function () {
            Http::fake([PIX_AUTOMATIC_URL.'/authorizations/auth_1' => Http::response(authorizationPayload([
                'status' => 'CANCELLED',
                'cancellationDate' => '2027-02-01',
                'cancellationReason' => 'REQUESTED_BY_RECEIVER_USER',
            ]))]);

            $result = $this->resource->cancelAuthorization('auth_1');

            expect($result->status)->toBe('CANCELLED')
                ->and($result->cancellationDate->format('Y-m-d'))->toBe('2027-02-01')
                ->and($result->cancellationReason)->toBe('REQUESTED_BY_RECEIVER_USER');

            Http::assertSent(fn ($request) => $request->method() === 'DELETE');
        });

    });

    describe('payment instructions', function () {

        it('lists payment instructions with filters', function () {
            Http::fake([PIX_AUTOMATIC_URL.'/paymentInstructions*' => Http::response(pixAutomaticListPayload([instructionPayload()]))]);

            $result = $this->resource->listPaymentInstructions(['authorizationId' => 'auth_1', 'status' => 'REFUSED']);

            expect($result)->toBeInstanceOf(ListResponse::class)
                ->and($result->getDataAs(PaymentInstructionResponse::class)->first()->paymentId)->toBe('pay_tsp88gie3b5e6o2p');

            Http::assertSent(fn ($request) => $request->method() === 'GET'
                && $request->url() === PIX_AUTOMATIC_URL.'/paymentInstructions?authorizationId=auth_1&status=REFUSED');
        });

        it('finds a payment instruction', function () {
            Http::fake([PIX_AUTOMATIC_URL.'/paymentInstructions/ins_1' => Http::response(instructionPayload())]);

            $result = $this->resource->findPaymentInstruction('ins_1');

            expect($result)->toBeInstanceOf(PaymentInstructionResponse::class)
                ->and($result->endToEndIdentifier)->toBe('E00416968202111161635q5bk0brYk2C')
                ->and($result->authorization->id)->toBe('a33047b1-fb19-4b68-9373-a7ba8a8162aa')
                ->and($result->authorization->customerId)->toBe('cus_000005735721')
                ->and($result->dueDate->format('Y-m-d'))->toBe('2027-01-31')
                ->and($result->refusalReason)->toBe('INSUFFICIENT_BALANCE');

            Http::assertSent(fn ($request) => $request->method() === 'GET');
        });

        it('retries a payment instruction', function (array|PaymentInstructionRetryCreate $data) {
            Http::fake([PIX_AUTOMATIC_URL.'/paymentInstructions/ins_1/retries' => Http::response(instructionPayload([
                'status' => 'AWAITING_REQUEST',
                'purpose' => 'RETRY_AFTER_DUE_DATE',
                'retryAttempt' => 1,
            ]), 201)]);

            $result = $this->resource->retryPaymentInstruction('ins_1', $data);

            expect($result->purpose)->toBe('RETRY_AFTER_DUE_DATE')
                ->and($result->retryAttempt)->toBe(1);

            Http::assertSent(fn ($request) => $request->method() === 'POST'
                && $request->data() === ['dueDate' => '2027-02-03']);
        })->with([
            'array' => fn () => ['dueDate' => '2027-02-03'],
            'entity' => fn () => PaymentInstructionRetryCreate::make()->dueDate('2027-02-03'),
        ]);

    });

});
