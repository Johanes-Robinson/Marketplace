<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DiscussionRoom extends Model
{
    /**
     * Kategori topik yang tersedia untuk ruang diskusi UMKM.
     */
    public const CATEGORIES = [
        'Pemasaran & Promosi',
        'Keuangan & Harga',
        'Produk & Kemasan',
        'Pengiriman & Logistik',
        'Legalitas & Perizinan',
        'Tips & Cerita Usaha',
        'Tanya Jawab',
    ];

    protected $fillable = [
        'title',
        'category',
        'description',
        'creator_id',
        'last_message_at',
    ];

    protected $casts = [
        'last_message_at' => 'datetime',
    ];

    public function messages(): HasMany
    {
        return $this->hasMany(DiscussionMessage::class, 'room_id');
    }

    public function members(): HasMany
    {
        return $this->hasMany(DiscussionRoomMember::class, 'room_id');
    }

    public function latestMessage(): HasOne
    {
        return $this->hasOne(DiscussionMessage::class, 'room_id')->latestOfMany();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id', 'custom_id');
    }

    public function isMember(string $userId): bool
    {
        return $this->members()->where('user_id', $userId)->exists();
    }

    public function isOwnedBy(string $userId): bool
    {
        return $this->creator_id === $userId;
    }
}
