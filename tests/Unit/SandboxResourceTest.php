<?php

use Illuminate\Support\Facades\Http;
use Leopaulo88\Asaas\Asaas;
use Leopaulo88\Asaas\Entities\Payment\PaymentResponse;
use Leopaulo88\Asaas\Exceptions\InvalidEnvironmentException;

beforeEach(fn () => Http::preventStrayRequests());

dataset('sandbox actions', [
    'confirm payment' => ['confirmPayment', 'confirm', 'RECEIVED'],
    'force overdue' => ['forceOverdue', 'overdue', 'OVERDUE'],
    'confirm refund' => ['confirmRefund', 'refund/confirm', 'REFUNDED'],
    'fail refund' => ['failRefund', 'refund/fail', 'RECEIVED'],
]);

describe('SandboxResource', function () {

    it('calls the sandbox endpoint', function (string $method, string $path, string $status) {
        $url = "https://sandbox.asaas.com/api/v3/sandbox/payment/pay_123/{$path}";

        Http::fake([$url => Http::response(['object' => 'payment', 'id' => 'pay_123', 'status' => $status])]);

        $result = (new Asaas('test_api_key', 'sandbox'))->sandbox()->{$method}('pay_123');

        expect($result)->toBeInstanceOf(PaymentResponse::class)
            ->and($result->status)->toBe($status);

        Http::assertSent(fn ($request) => $request->method() === 'POST' && $request->url() === $url);
    })->with('sandbox actions');

    it('refuses to run in production without calling the API', function (string $method) {
        Http::fake();

        expect(fn () => (new Asaas('test_api_key', 'production'))->sandbox()->{$method}('pay_123'))
            ->toThrow(InvalidEnvironmentException::class, 'only available in the Asaas sandbox');

        Http::assertNothingSent();
    })->with('sandbox actions');

    it('looks at the URL when the environment has a custom name', function () {
        config()->set('asaas.api_urls', [
            'live' => 'https://api.asaas.com/v3',
            'testing' => 'https://api-sandbox.asaas.com/v3',
        ]);
        Http::fake(['https://api-sandbox.asaas.com/*' => Http::response(['object' => 'payment', 'id' => 'pay_123'])]);

        expect(fn () => (new Asaas('test_api_key', 'live'))->sandbox()->confirmPayment('pay_123'))
            ->toThrow(InvalidEnvironmentException::class)
            ->and((new Asaas('test_api_key', 'testing'))->sandbox()->confirmPayment('pay_123')->id)->toBe('pay_123');
    });

});
