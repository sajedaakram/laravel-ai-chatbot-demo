@extends('admin.layout')

@section('title', 'Conversation #' . $conversation->id)

@section('content')

{{-- Conversation Info --}}
<div class="bg-white rounded-xl border border-gray-200 p-6 mb-6">
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 text-sm">
        <div>
            <span class="text-gray-400 text-xs block">Title</span>
            <span class="font-medium">{{ $conversation->title ?: 'Untitled' }}</span>
        </div>
        <div>
            <span class="text-gray-400 text-xs block">Preset</span>
            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-700">
                {{ $conversation->preset }}
            </span>
        </div>
        <div>
            <span class="text-gray-400 text-xs block">Language</span>
            <span class="font-medium">{{ strtoupper($conversation->language) }}</span>
        </div>
        <div>
            <span class="text-gray-400 text-xs block">Messages</span>
            <span class="font-medium">{{ $conversation->messages_count }}</span>
        </div>
        <div>
            <span class="text-gray-400 text-xs block">Created</span>
            <span class="font-medium">{{ $conversation->created_at->format('M d, Y H:i') }}</span>
        </div>
    </div>
</div>

{{-- Messages Thread --}}
<div class="bg-white rounded-xl border border-gray-200 p-6">
    <h2 class="text-sm font-semibold text-gray-700 mb-4">Messages</h2>

    <div class="space-y-4" dir="{{ $conversation->language === 'ar' ? 'rtl' : 'ltr' }}">
        @forelse($conversation->messages as $message)
            <div class="flex {{ $message->role === 'user' ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-[75%] rounded-2xl px-4 py-3 text-sm
                    {{ $message->role === 'user'
                        ? 'bg-indigo-600 text-white rounded-br-sm'
                        : 'bg-gray-100 text-gray-800 rounded-bl-sm' }}">
                    <div class="whitespace-pre-wrap">{{ $message->content }}</div>
                    <div class="mt-1 text-xs {{ $message->role === 'user' ? 'text-indigo-200' : 'text-gray-400' }}">
                        {{ $message->created_at->format('H:i') }}
                        @if($message->tokens_used)
                            &middot; {{ $message->tokens_used }} tokens
                        @endif
                        @if($message->model)
                            &middot; {{ $message->model }}
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p class="text-gray-400 text-sm text-center py-8">No messages in this conversation</p>
        @endforelse
    </div>
</div>

<div class="mt-4">
    <a href="{{ route('admin.conversations') }}" class="text-sm text-indigo-600 hover:text-indigo-800 transition">
        &larr; Back to Conversations
    </a>
</div>

@endsection
