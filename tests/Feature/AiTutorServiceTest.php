<?php

namespace Tests\Feature;

use App\Services\AiTutorService;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AiTutorServiceTest extends TestCase
{
    public function test_snifoxai_model_is_used_when_api_key_is_configured(): void
    {
        config()->set('services.snifoxai.key', 'snfx-test-key');
        config()->set('services.snifoxai.base_url', 'https://core.snifoxai.com/v1/');
        config()->set('services.snifoxai.model', 'anthropic/claude-opus-4.6');
        config()->set('services.gemini.key', 'gemini-test-key');

        Http::preventStrayRequests();
        Http::fake([
            'core.snifoxai.com/v1/chat/completions' => Http::response([
                'choices' => [
                    ['message' => ['content' => 'Jawaban dari SnifoxAI']],
                ],
            ]),
        ]);

        $result = app(AiTutorService::class)->answer('Jelaskan gravitasi', 'Fisika');

        $this->assertSame([
            'reply' => 'Jawaban dari SnifoxAI',
            'mode' => 'snifoxai',
        ], $result);

        Http::assertSent(fn (Request $request): bool => $request->method() === 'POST'
                && $request->url() === 'https://core.snifoxai.com/v1/chat/completions'
                && $request->hasHeader('Authorization', 'Bearer snfx-test-key')
                && $request['model'] === 'anthropic/claude-opus-4.6'
                && $request['messages'][1]['content'] === 'Jelaskan gravitasi'
        );
    }
}
