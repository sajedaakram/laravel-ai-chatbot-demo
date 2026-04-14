@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')

{{-- Stats Cards --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="flex items-center justify-between mb-3">
            <span class="text-sm text-gray-500">Total Conversations</span>
            <div class="w-9 h-9 bg-indigo-100 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
            </div>
        </div>
        <div class="text-2xl font-bold">{{ number_format($stats['total_conversations']) }}</div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="flex items-center justify-between mb-3">
            <span class="text-sm text-gray-500">Total Messages</span>
            <div class="w-9 h-9 bg-teal-100 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
        </div>
        <div class="text-2xl font-bold">{{ number_format($stats['total_messages']) }}</div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="flex items-center justify-between mb-3">
            <span class="text-sm text-gray-500">Messages Today</span>
            <div class="w-9 h-9 bg-orange-100 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
        </div>
        <div class="text-2xl font-bold">{{ number_format($stats['messages_today']) }}</div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="flex items-center justify-between mb-3">
            <span class="text-sm text-gray-500">Unique Sessions</span>
            <div class="w-9 h-9 bg-purple-100 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </div>
        </div>
        <div class="text-2xl font-bold">{{ number_format($stats['active_sessions']) }}</div>
    </div>
</div>

{{-- Messages Per Day Chart --}}
<div class="bg-white rounded-xl border border-gray-200 p-6 mb-8">
    <h2 class="text-sm font-semibold text-gray-700 mb-4">Messages — Last 7 Days</h2>
    @if($messagesPerDay->isNotEmpty())
        @php $maxCount = $messagesPerDay->max('count') ?: 1; @endphp
        <div class="flex items-end gap-3 h-32">
            @foreach($messagesPerDay as $day)
                <div class="flex-1 flex flex-col items-center gap-1">
                    <span class="text-xs text-gray-500 font-medium">{{ $day->count }}</span>
                    <div
                        class="w-full bg-indigo-500 rounded-t-md transition-all"
                        style="height: {{ max(4, ($day->count / $maxCount) * 100) }}%;"
                    ></div>
                    <span class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($day->date)->format('D') }}</span>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-gray-400 text-sm text-center py-8">No messages yet</p>
    @endif
</div>

{{-- Recent Conversations --}}
<div class="bg-white rounded-xl border border-gray-200">
    <div class="px-6 py-4 border-b border-gray-100">
        <h2 class="text-sm font-semibold text-gray-700">Recent Conversations</h2>
    </div>
    @if($recentConversations->isNotEmpty())
        <div class="divide-y divide-gray-100">
            @foreach($recentConversations as $conv)
                <a href="{{ route('admin.conversations.show', $conv) }}" class="flex items-center justify-between px-6 py-4 hover:bg-gray-50 transition">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-xs font-medium text-gray-600">
                            {{ strtoupper(substr($conv->preset, 0, 2)) }}
                        </div>
                        <div>
                            <div class="text-sm font-medium">{{ $conv->title ?: 'Untitled' }}</div>
                            <div class="text-xs text-gray-400">{{ $conv->preset }} &middot; {{ $conv->language }} &middot; {{ $conv->messages_count }} messages</div>
                        </div>
                    </div>
                    <span class="text-xs text-gray-400">{{ $conv->created_at->diffForHumans() }}</span>
                </a>
            @endforeach
        </div>
    @else
        <p class="text-gray-400 text-sm text-center py-8">No conversations yet</p>
    @endif
</div>

@endsection
