<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Conversation extends Model
{
    protected $fillable = [
        'session_id',
        'title',
        'language',
        'preset',
        'system_prompt',
        'metadata',
        'messages_count',
        'last_message_at',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'last_message_at' => 'datetime',
        ];
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function scopeForSession(Builder $query, string $sessionId): Builder
    {
        return $query->where('session_id', $sessionId);
    }

    public function addMessage(string $role, string $content, ?int $tokensUsed = null, ?string $model = null): Message
    {
        $message = $this->messages()->create([
            'role' => $role,
            'content' => $content,
            'tokens_used' => $tokensUsed,
            'model' => $model,
        ]);

        $this->increment('messages_count');
        $this->update(['last_message_at' => now()]);

        if ($role === 'user' && ! $this->title) {
            $this->update(['title' => str($content)->limit(60)->toString()]);
        }

        return $message;
    }
}
