<?php

namespace App\Services\AI;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use RuntimeException;

class GeminiFallbackService
{
    private const FALLBACK_STATUSES = [404, 408, 429, 500, 502, 503, 504];

    public function __construct(private GeminiClient $client) {}

    public function isConfigured(): bool
    {
        return filled(config('services.gemini.key')) && $this->models() !== [];
    }

    public function reply(string $system, array $messages, int $maxTokens = 1200): string
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Gemini is not configured.');
        }

        $models = $this->models();
        $attempted = [];
        $discovered = false;
        while (count($attempted) < 5) {
            if ($models === []) {
                if ($discovered || ! config('services.gemini.discover_models', true)) {
                    break;
                }
                $discovered = true;
                $models = array_values(array_diff($this->discoverModels(), $attempted));
                if ($models === []) {
                    break;
                }
            }
            $model = array_shift($models);
            if (Cache::has($this->cooldownKey($model))) {
                continue;
            }
            $attempted[] = $model;
            try {
                $response = $this->client->generate($model, $system, $messages, $maxTokens);
            } catch (ConnectionException) {
                Log::warning('Gemini connection failed.', ['model' => $model]);
                $this->cooldown($model, 15);
                continue;
            }

            if (! $response->successful()) {
                Log::warning('Gemini request failed.', ['model' => $model, 'status' => $response->status()]);
                if (in_array($response->status(), self::FALLBACK_STATUSES, true)) {
                    $seconds = match ($response->status()) {
                        404 => 300,
                        429 => 60,
                        default => 15,
                    };
                    $retryAfter = $response->header('Retry-After');
                    if (is_string($retryAfter) && ctype_digit($retryAfter)) {
                        $seconds = max($seconds, min(3600, (int) $retryAfter));
                    }
                    $this->cooldown($model, $seconds);
                    continue;
                }
                throw new RuntimeException('Gemini rejected the request.');
            }

            $candidate = $response->json('candidates.0');
            if (! is_array($candidate) || ($candidate['finishReason'] ?? null) !== 'STOP') {
                throw new RuntimeException('Gemini did not complete the response.');
            }

            $text = collect($candidate['content']['parts'] ?? [])
                ->filter(fn ($part) => is_array($part) && empty($part['thought']) && is_string($part['text'] ?? null))
                ->pluck('text')->implode('');
            if (trim($text) === '') {
                throw new RuntimeException('Gemini returned an empty response.');
            }

            Log::info('Gemini gift assistant completed.', ['model' => $model]);

            return trim($text);
        }

        throw new RuntimeException('All configured Gemini models are unavailable.');
    }

    private function cooldownKey(string $model): string
    {
        return 'gemini:cooldown:'.hash('sha256', config('services.gemini.key').'|'.$model);
    }

    private function cooldown(string $model, int $seconds): void
    {
        Cache::put($this->cooldownKey($model), true, $seconds);
    }

    private function discoverModels(): array
    {
        $key = 'gemini:models:'.hash('sha256', (string) config('services.gemini.key'));

        return Cache::remember($key, 300, function (): array {
            $models = [];
            $page = null;
            try {
                for ($i = 0; $i < 3; $i++) {
                    $response = $this->client->listModels($page);
                    if (! $response->successful()) {
                        break;
                    }
                    foreach ($response->json('models', []) as $entry) {
                        $name = str_replace('models/', '', (string) ($entry['name'] ?? ''));
                        if (preg_match('/^gemini-[0-9][a-z0-9.-]*-flash(?:-lite)?(?:-[0-9]+)?$/D', $name)
                            && in_array('generateContent', $entry['supportedGenerationMethods'] ?? [], true)) {
                            $models[] = $name;
                        }
                    }
                    $page = $response->json('nextPageToken');
                    if (! is_string($page) || $page === '') {
                        break;
                    }
                }
            } catch (ConnectionException) {
                Log::warning('Gemini model discovery connection failed.');
            }
            return array_values(array_unique($models));
        });
    }

    private function models(): array
    {
        $models = array_filter(
            array_map('trim', explode(',', (string) config('services.gemini.models'))),
            fn (string $model) => preg_match('/^gemini-[a-z0-9.-]+$/D', $model) === 1,
        );

        return array_slice(array_values(array_unique($models)), 0, 5);
    }
}
