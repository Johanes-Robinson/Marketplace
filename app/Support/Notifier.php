<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Notifier
{
    /**
     * Simpan notifikasi database untuk seorang user.
     *
     * Dashboard customer/seller membaca data ini sebagai array
     * dengan key 'title' dan 'message'.
     */
    public static function send(
        ?string $userId,
        string $title,
        string $message,
        ?string $url = null,
        string $type = 'App\\Notifications\\Info'
    ): void {
        if (empty($userId)) {
            return;
        }

        $now = now();

        DB::table('notifications')->insert([
            'id' => (string) Str::uuid(),
            'type' => $type,
            'notifiable_type' => User::class,
            'notifiable_id' => $userId,
            'data' => json_encode([
                'title' => $title,
                'message' => $message,
                'url' => $url,
            ]),
            'read_at' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}
