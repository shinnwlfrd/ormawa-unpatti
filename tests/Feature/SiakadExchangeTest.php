<?php

namespace Tests\Feature;

use App\Services\SiakadExchange;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SiakadExchangeTest extends TestCase
{
    public function test_it_reads_and_sends_using_the_configured_contract(): void
    {
        Http::preventStrayRequests();
        Http::fake(['siakad.test/*' => Http::response(['success' => true])]);
        config(['siakad_exchange.enabled' => true, 'siakad_exchange.base_url' => 'https://siakad.test',
            'siakad_exchange.api_key' => 'test-token', 'siakad_exchange.student_path' => '/students',
            'siakad_exchange.outbound_path' => '/records']);

        $client = app(SiakadExchange::class);
        $this->assertTrue($client->findStudent('123')['success']);
        $this->assertTrue($client->send(['nim' => '123'])['success']);
        Http::assertSent(fn ($request) => $request->method() === 'GET'
            && str_starts_with($request->url(), 'https://siakad.test/students?')
            && $request['nim'] === '123'
            && $request->hasHeader('Authorization', 'Bearer test-token'));
        Http::assertSent(fn ($request) => $request->method() === 'POST'
            && $request->url() === 'https://siakad.test/records'
            && $request['nim'] === '123');
    }

    public function test_it_refuses_requests_when_disabled(): void
    {
        Http::fake();
        config(['siakad_exchange.enabled' => false]);
        try {
            app(SiakadExchange::class)->send(['nim' => '123']);
            $this->fail('Disabled integration must not send requests.');
        } catch (\RuntimeException $exception) {
            $this->assertNotSame('', $exception->getMessage());
        }
        Http::assertNothingSent();
    }

    public function test_it_reports_http_errors(): void
    {
        Http::preventStrayRequests();
        Http::fake(['siakad.test/*' => Http::response([], 500)]);
        config(['siakad_exchange.enabled' => true, 'siakad_exchange.base_url' => 'https://siakad.test',
            'siakad_exchange.student_path' => '/students']);
        $this->expectException(\Illuminate\Http\Client\RequestException::class);
        app(SiakadExchange::class)->findStudent('123');
    }
}
