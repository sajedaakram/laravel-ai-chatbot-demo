<?php

namespace App\Services;

use App\Models\Conversation;
use App\Models\Message;
use Generator;

class ChatService
{
    public function __construct(
        protected AIService $aiService,
    ) {}

    public function getOrCreateConversation(string $sessionId, ?string $preset = null, string $language = 'en'): Conversation
    {
        $preset = $preset ?? config('chatbot.active_preset', 'general');

        return Conversation::forSession($sessionId)
            ->where('preset', $preset)
            ->latest()
            ->first()
            ?? Conversation::create([
                'session_id' => $sessionId,
                'language' => $language,
                'preset' => $preset,
            ]);
    }

    public function createConversation(string $sessionId, string $preset = 'general', string $language = 'en'): Conversation
    {
        return Conversation::create([
            'session_id' => $sessionId,
            'language' => $language,
            'preset' => $preset,
        ]);
    }

    public function sendMessage(Conversation $conversation, string $userMessage): Message
    {
        $language = $this->aiService->detectLanguage($userMessage);
        $conversation->update(['language' => $language]);

        $conversation->addMessage('user', $userMessage);

        $systemPrompt = $conversation->system_prompt
            ?? $this->aiService->getSystemPrompt($conversation->preset);

        $history = $this->getConversationHistory($conversation);
        $messages = $this->aiService->buildMessages($systemPrompt, $history);

        $response = $this->aiService->chat($messages);

        return $conversation->addMessage(
            'assistant',
            $response['content'],
            $response['tokens'],
            $response['model'],
        );
    }

    public function streamMessage(Conversation $conversation, string $userMessage): Generator
    {
        $language = $this->aiService->detectLanguage($userMessage);
        $conversation->update(['language' => $language]);

        $conversation->addMessage('user', $userMessage);

        $systemPrompt = $conversation->system_prompt
            ?? $this->aiService->getSystemPrompt($conversation->preset);

        $history = $this->getConversationHistory($conversation);
        $messages = $this->aiService->buildMessages($systemPrompt, $history);

        $fullContent = '';

        foreach ($this->aiService->streamChat($messages) as $chunk) {
            $fullContent .= $chunk;
            yield $chunk;
        }

        $conversation->addMessage(
            'assistant',
            $fullContent,
            null,
            config('chatbot.model'),
        );
    }

    public function getConversationHistory(Conversation $conversation): \Illuminate\Database\Eloquent\Collection
    {
        return $conversation->messages()->orderBy('created_at')->get();
    }

    public function clearMessages(Conversation $conversation): void
    {
        $conversation->messages()->delete();
        $conversation->update([
            'messages_count' => 0,
            'title' => null,
            'last_message_at' => null,
        ]);
    }
}
