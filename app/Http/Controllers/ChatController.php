<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Services\AIService;
use App\Services\ChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ChatController extends Controller
{
    public function __construct(
        protected ChatService $chatService,
        protected AIService $aiService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $preset = $request->query('preset', config('chatbot.active_preset'));
        $conversation = $this->chatService->getOrCreateConversation(
            $request->session()->getId(),
            $preset,
        );

        return response()->json([
            'conversation' => $conversation,
            'messages' => $this->chatService->getConversationHistory($conversation),
            'preset' => $this->aiService->getPreset($preset),
        ]);
    }

    public function startConversation(Request $request): JsonResponse
    {
        $request->validate([
            'preset' => 'sometimes|string|max:50',
            'language' => 'sometimes|string|in:en,ar',
        ]);

        $preset = $request->input('preset', config('chatbot.active_preset'));
        $conversation = $this->chatService->createConversation(
            $request->session()->getId(),
            $preset,
            $request->input('language', 'en'),
        );

        $presetConfig = $this->aiService->getPreset($preset);

        return response()->json([
            'conversation' => $conversation,
            'messages' => [],
            'preset' => $presetConfig,
        ], 201);
    }

    public function sendMessage(Request $request): StreamedResponse|JsonResponse
    {
        $request->validate([
            'message' => 'required|string|max:2000',
            'conversation_id' => 'sometimes|exists:conversations,id',
            'preset' => 'sometimes|string|max:50',
        ]);

        $sessionId = $request->session()->getId();

        $conversation = $request->has('conversation_id')
            ? Conversation::where('session_id', $sessionId)->findOrFail($request->input('conversation_id'))
            : $this->chatService->getOrCreateConversation(
                $sessionId,
                $request->input('preset', config('chatbot.active_preset')),
            );

        $userMessage = $request->input('message');

        if ($request->header('Accept') === 'text/event-stream') {
            return $this->streamResponse($conversation, $userMessage);
        }

        $message = $this->chatService->sendMessage($conversation, $userMessage);

        return response()->json([
            'message' => $message,
            'conversation_id' => $conversation->id,
        ]);
    }

    protected function streamResponse(Conversation $conversation, string $userMessage): StreamedResponse
    {
        return response()->stream(function () use ($conversation, $userMessage) {
            foreach ($this->chatService->streamMessage($conversation, $userMessage) as $chunk) {
                echo 'data: '.json_encode(['content' => $chunk])."\n\n";

                if (ob_get_level() > 0) {
                    ob_flush();
                }
                flush();
            }

            echo "data: [DONE]\n\n";

            if (ob_get_level() > 0) {
                ob_flush();
            }
            flush();
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'Connection' => 'keep-alive',
            'X-Accel-Buffering' => 'no',
        ]);
    }

    public function clearConversation(Request $request, Conversation $conversation): JsonResponse
    {
        if ($conversation->session_id !== $request->session()->getId()) {
            abort(403);
        }

        $this->chatService->clearMessages($conversation);

        return response()->json(['cleared' => true]);
    }

    public function toggleLanguage(Request $request, Conversation $conversation): JsonResponse
    {
        if ($conversation->session_id !== $request->session()->getId()) {
            abort(403);
        }

        $newLang = $conversation->language === 'en' ? 'ar' : 'en';
        $conversation->update(['language' => $newLang]);

        return response()->json([
            'language' => $newLang,
        ]);
    }

    public function getPresets(): JsonResponse
    {
        $presets = $this->aiService->getAllPresets();
        $active = config('chatbot.active_preset');

        return response()->json([
            'presets' => $presets,
            'active' => $active,
        ]);
    }

    public function switchPreset(Request $request, string $key): JsonResponse
    {
        $presets = $this->aiService->getAllPresets();

        if (! isset($presets[$key])) {
            return response()->json(['error' => 'Preset not found'], 404);
        }

        $conversation = $this->chatService->createConversation(
            $request->session()->getId(),
            $key,
            $request->input('language', 'en'),
        );

        return response()->json([
            'conversation' => $conversation,
            'messages' => [],
            'preset' => $presets[$key],
            'preset_key' => $key,
        ], 201);
    }
}
