<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Conversation extends Model
{
    protected $fillable = [
        'type',
        'participant_one',
        'participant_two',
        'order_id',
        'last_message_at',
    ];

    protected $casts = [
        'last_message_at' => 'datetime',
    ];

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function latestMessage(): HasOne
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    public function involves(string $userId): bool
    {
        return $this->participant_one === $userId || $this->participant_two === $userId;
    }

    public function otherParticipantId(string $userId): string
    {
        return $this->participant_one === $userId
            ? (string) $this->participant_two
            : (string) $this->participant_one;
    }

    public function unreadCountFor(string $userId): int
    {
        return $this->messages()
            ->where('sender_id', '!=', $userId)
            ->whereNull('read_at')
            ->count();
    }

    public static function unreadCountForUser(string $userId): int
    {
        return Message::query()
            ->whereNull('read_at')
            ->where('sender_id', '!=', $userId)
            ->whereHas('conversation', function ($query) use ($userId) {
                $query->where('participant_one', $userId)
                    ->orWhere('participant_two', $userId);
            })
            ->count();
    }
}
