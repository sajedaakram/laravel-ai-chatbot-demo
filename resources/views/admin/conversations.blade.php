@extends('admin.layout')

@section('title', 'Conversations')

@section('content')

<div class="bg-white rounded-xl border border-gray-200">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs text-gray-500 uppercase tracking-wider border-b border-gray-200">
                    <th class="px-6 py-3">ID</th>
                    <th class="px-6 py-3">Title</th>
                    <th class="px-6 py-3">Preset</th>
                    <th class="px-6 py-3">Language</th>
                    <th class="px-6 py-3">Messages</th>
                    <th class="px-6 py-3">Created</th>
                    <th class="px-6 py-3">Last Message</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($conversations as $conv)
                    <tr class="hover:bg-gray-50 cursor-pointer" onclick="window.location='{{ route('admin.conversations.show', $conv) }}'">
                        <td class="px-6 py-4 text-gray-400 font-mono text-xs">#{{ $conv->id }}</td>
                        <td class="px-6 py-4 font-medium">{{ $conv->title ?: 'Untitled' }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-700">
                                {{ $conv->preset }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-500">{{ strtoupper($conv->language) }}</td>
                        <td class="px-6 py-4 text-gray-500">{{ $conv->messages_count }}</td>
                        <td class="px-6 py-4 text-gray-400 text-xs">{{ $conv->created_at->format('M d, H:i') }}</td>
                        <td class="px-6 py-4 text-gray-400 text-xs">{{ $conv->last_message_at?->diffForHumans() ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-400">No conversations yet</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($conversations->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $conversations->links() }}
        </div>
    @endif
</div>

@endsection
