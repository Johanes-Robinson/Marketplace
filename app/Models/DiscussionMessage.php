<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DiscussionMessage extends Model
{
    protected $fillable = [
        'room_id',
        'sender_id',
        'body',
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(DiscussionRoom::class, 'room_id');
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id', 'custom_id');
    }

    /**
     * Jumlah pesan belum dibaca per ruang untuk seorang user.
     * Hanya menghitung ruang yang benar-benar diikuti user tersebut.
     *
     * @return array<int, int> [room_id => jumlah]
     */
    public static function unreadCountsForUser(string $userId): array
    {
        return static::query()
            ->from('discussion_messages as m')
            ->join('discussion_room_members as mem', function ($join) use ($userId) {
                $join->on('mem.room_id', '=', 'm.room_id')
                    ->where('mem.user_id', '=', $userId);
            })
            ->where('m.sender_id', '!=', $userId)
            ->where(function ($query) {
                $query->whereNull('mem.last_read_message_id')
                    ->orWhereColumn('m.id', '>', 'mem.last_read_message_id');
            })
            ->groupBy('m.room_id')
            ->selectRaw('m.room_id as room_id, count(*) as total')
            ->get()
            ->pluck('total', 'room_id')
            ->all();
    }

    /**
     * Total pesan belum dibaca dari seluruh ruang diskusi yang diikuti user.
     */
    public static function unreadCountForUser(string $userId): int
    {
        return (int) array_sum(static::unreadCountsForUser($userId));
    }
}
