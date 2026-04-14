<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_conversations' => Conversation::count(),
            'total_messages' => Message::count(),
            'messages_today' => Message::whereDate('created_at', today())->count(),
            'active_sessions' => Conversation::distinct('session_id')->count('session_id'),
        ];

        $recentConversations = Conversation::latest()
            ->take(10)
            ->get();

        $messagesPerDay = Message::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(7))
            ->groupByRaw('DATE(created_at)')
            ->orderByRaw('DATE(created_at)')
            ->get();

        return view('admin.dashboard', compact('stats', 'recentConversations', 'messagesPerDay'));
    }

    public function conversations(Request $request): View
    {
        $conversations = Conversation::withCount('messages')
            ->latest()
            ->paginate(20);

        return view('admin.conversations', compact('conversations'));
    }

    public function showConversation(Conversation $conversation): View
    {
        $conversation->load('messages');

        return view('admin.conversation-show', compact('conversation'));
    }
}
