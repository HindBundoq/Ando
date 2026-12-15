<?php

namespace App\Services;

use Anthropic\Client;
use Anthropic\Core\Exceptions\APIException;
use RuntimeException;

// Thin wrapper around the Anthropic SDK so the rest of the app never touches it directly.
class AiService
{
    private ?Client $client = null;

    public function isConfigured(): bool
    {
        return filled(config('services.anthropic.key'));
    }

    /**
     * @param  array<int, array{role: string, content: string}>  $messages
     */
    public function reply(string $system, array $messages, int $maxTokens = 2000, string $effort = 'low'): string
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('AI is not configured.');
        }

        try {
            $response = $this->client()->beta->messages->create(
                model: config('services.anthropic.model'),
                maxTokens: $maxTokens,
                system: $system,
                messages: $messages,
                outputConfig: ['effort' => $effort],
                betas: ['server-side-fallback-2026-07-01'],
                fallbacks: 'default',
            );
        } catch (APIException $e) {
            throw new RuntimeException('AI request failed.', 0, $e);
        }

        if ($response->stopReason === 'refusal') {
            throw new RuntimeException('AI declined the request.');
        }

        $text = '';
        foreach ($response->content as $block) {
            if ($block->type === 'text') {
                $text .= $block->text;
            }
        }

        return trim($text);
    }

    private function client(): Client
    {
        return $this->client ??= new Client(
            apiKey: config('services.anthropic.key'),
            requestOptions: ['timeout' => 20, 'maxRetries' => 1],
        );
    }
}
