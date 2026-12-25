<?php

namespace App\Services\AI;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class GeminiClient
{
    public function generate(string $model, string $system, array $messages, int $maxTokens): Response
    {
        return Http::acceptJson()
            ->withHeaders(['x-goog-api-key' => config('services.gemini.key')])
            ->connectTimeout(5)->timeout(15)
            ->withOptions(['allow_redirects' => false])
            ->post('https://generativelanguage.googleapis.com/v1beta/models/'.rawurlencode($model).':generateContent', [
                'systemInstruction' => ['parts' => [['text' => $system]]],
                'contents' => array_map(fn (array $message) => [
                    'role' => $message['role'] === 'assistant' ? 'model' : 'user',
                    'parts' => $this->parts($message),
                ], $messages),
                'generationConfig' => [
                    'maxOutputTokens' => $maxTokens,
                    'responseMimeType' => 'application/json',
                ],
            ]);
    }
    public function listModels(?string $pageToken = null): Response
    {
        return Http::acceptJson()
            ->withHeaders(['x-goog-api-key' => config('services.gemini.key')])
            ->connectTimeout(5)->timeout(8)
            ->withOptions(['allow_redirects' => false])
            ->get('https://generativelanguage.googleapis.com/v1beta/models', array_filter([
                'pageSize' => 100,
                'pageToken' => $pageToken,
            ]));
    }

    private function parts(array $message): array
    {
        $parts = [['text' => $message['content']]];
        if ($message['role'] === 'user' && isset($message['image'])) {
            $parts[] = ['inlineData' => $message['image']];
        }

        return $parts;
    }
}
