<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * PK user adalah string (custom_id), tapi kolom notifiable_id dibuat sebagai
     * unsigned big integer oleh morphs(). Akibatnya notifikasi tidak pernah
     * tersimpan/muncul. Kolom ini diubah jadi string agar cocok dengan User.
     */
    public function up(): void
    {
        if (! Schema::hasTable('notifications') || ! Schema::hasColumn('notifications', 'notifiable_id')) {
            return;
        }

        Schema::table('notifications', function (Blueprint $table) {
            $table->string('notifiable_id', 255)->change();
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('notifications') || ! Schema::hasColumn('notifications', 'notifiable_id')) {
            return;
        }

        Schema::table('notifications', function (Blueprint $table) {
            $table->unsignedBigInteger('notifiable_id')->change();
        });
    }
};
