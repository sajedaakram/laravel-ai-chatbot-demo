<?php

namespace App\Services;

use Generator;
use Illuminate\Support\Collection;
use OpenAI\Laravel\Facades\OpenAI;

class AIService
{
    public function chat(array $messages, ?string $model = null): array
    {
        $response = OpenAI::chat()->create([
            'model' => $model ?? config('chatbot.model'),
            'messages' => $messages,
            'max_tokens' => config('chatbot.max_tokens'),
            'temperature' => config('chatbot.temperature'),
        ]);

        return [
            'content' => $response->choices[0]->message->content,
            'tokens' => $response->usage->totalTokens ?? null,
            'model' => $response->model,
        ];
    }

    public function streamChat(array $messages, ?string $model = null): Generator
    {
        $stream = OpenAI::chat()->createStreamed([
            'model' => $model ?? config('chatbot.model'),
            'messages' => $messages,
            'max_tokens' => config('chatbot.max_tokens'),
            'temperature' => config('chatbot.temperature'),
        ]);

        foreach ($stream as $response) {
            $content = $response->choices[0]->delta->content ?? '';

            if ($content !== '') {
                yield $content;
            }
        }
    }

    public function buildMessages(string $systemPrompt, Collection $history): array
    {
        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
        ];

        foreach ($history as $msg) {
            if ($msg->role === 'system') {
                continue;
            }

            $messages[] = [
                'role' => $msg->role,
                'content' => $msg->content,
            ];
        }

        return $messages;
    }

    public function detectLanguage(string $text): string
    {
        $arabicCount = preg_match_all('/[\x{0600}-\x{06FF}]/u', $text);
        $totalAlpha = preg_match_all('/\pL/u', $text);

        if ($totalAlpha === 0) {
            return 'en';
        }

        return ($arabicCount / $totalAlpha) > 0.3 ? 'ar' : 'en';
    }

    public function getSystemPrompt(?string $presetKey = null): string
    {
        $preset = $this->getPreset($presetKey);

        return $preset['prompt'] ?? config('chatbot.system_prompt');
    }

    public function getPreset(?string $key = null): array
    {
        $key = $key ?? config('chatbot.active_preset', 'general');
        $presets = config('chatbot.presets', []);

        return $presets[$key] ?? $presets['general'] ?? [];
    }

    public function getAllPresets(): array
    {
        return config('chatbot.presets', []);
    }
}
