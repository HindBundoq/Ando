<?php

namespace Tests\Feature;

use App\Services\AI\GeminiFallbackService;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Tests\TestCase;

class GeminiFallbackTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config([
            'services.gemini.key' => 'test-key',
            'services.gemini.discover_models' => false,
            'services.gemini.models' => 'gemini-3.5-flash-lite,gemini-3.5-flash,gemini-2.5-flash-lite',
        ]);
        Http::preventStrayRequests();
    }

    public function test_primary_model_uses_gemini_roles_and_json(): void
    {
        Http::fake(['*' => Http::response($this->answer())]);
        $this->assertSame('{"message":"Gift ideas","product_ids":[]}', $this->reply());
        Http::assertSentCount(1);
        Http::assertSent(fn (Request $request) => str_ends_with($request->url(), '/gemini-3.5-flash-lite:generateContent')
            && $request->hasHeader('x-goog-api-key', 'test-key')
            && $request['contents'][1]['role'] === 'model'
            && $request['generationConfig']['responseMimeType'] === 'application/json');
    }

    public function test_quota_and_unavailable_model_fall_back_in_order(): void
    {
        Http::fakeSequence()->push([], 429)->push([], 404)->push($this->answer());
        $this->reply();
        $urls = Http::recorded()->map(fn ($pair) => $pair[0]->url())->all();
        $this->assertSame(array_map(fn ($model) => 'https://generativelanguage.googleapis.com/v1beta/models/'.$model.':generateContent', [
            'gemini-3.5-flash-lite', 'gemini-3.5-flash', 'gemini-2.5-flash-lite',
        ]), $urls);
    }

    public function test_authentication_failure_does_not_retry(): void
    {
        Http::fake(['*' => Http::response([], 403)]);
        try {
            $this->reply();
            $this->fail('Expected provider rejection.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Gemini rejected the request.', $exception->getMessage());
            Http::assertSentCount(1);
        }
    }

    public function test_all_models_unavailable_stops_after_three_requests(): void
    {
        Http::fake(['*' => Http::response([], 503)]);
        try {
            $this->reply();
            $this->fail('Expected unavailable models.');
        } catch (RuntimeException $exception) {
            $this->assertSame('All configured Gemini models are unavailable.', $exception->getMessage());
            Http::assertSentCount(3);
        }
    }

    public function test_blocked_response_does_not_bypass_safety_with_fallback(): void
    {
        Http::fake(['*' => Http::response(['candidates' => [['finishReason' => 'SAFETY']]])]);
        try {
            $this->reply();
            $this->fail('Expected blocked response.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Gemini did not complete the response.', $exception->getMessage());
            Http::assertSentCount(1);
        }
    }

    public function test_five_configured_models_are_attempted(): void
    {
        config(['services.gemini.models' => 'gemini-a,gemini-b,gemini-c,gemini-d,gemini-e']);
        Http::fakeSequence()->push([], 503)->push([], 503)->push([], 404)->push([], 429)->push($this->answer());
        $this->reply();
        Http::assertSentCount(5);
    }

    public function test_discovery_supplies_additional_models(): void
    {
        config(['services.gemini.discover_models' => true, 'services.gemini.models' => 'gemini-a']);
        Http::fakeSequence()->push([], 503)->push(['models' => [
            ['name' => 'models/gemini-9-flash', 'supportedGenerationMethods' => ['generateContent']],
        ]])->push($this->answer());
        $this->reply();
        Http::assertSentCount(3);
    }

    private function reply(): string
    {
        return app(GeminiFallbackService::class)->reply('Gift assistant', [
            ['role' => 'user', 'content' => 'Hello'],
            ['role' => 'assistant', 'content' => 'Hello again'],
            ['role' => 'user', 'content' => 'Gift ideas'],
        ]);
    }

    private function answer(): array
    {
        return ['candidates' => [['finishReason' => 'STOP', 'content' => ['parts' => [
            ['text' => '{"message":"Gift ideas","product_ids":[]}'],
        ]]]]];
    }
}
