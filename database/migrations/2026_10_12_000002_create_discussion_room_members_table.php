<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('discussion_room_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('discussion_rooms')->cascadeOnDelete();
            $table->string('user_id', 255);
            // Pesan terakhir yang sudah dibaca; dipakai menghitung badge "belum dibaca".
            $table->unsignedBigInteger('last_read_message_id')->nullable();
            $table->timestamps();

            $table->unique(['room_id', 'user_id']);
            $table->index('user_id');

            $table->foreign('user_id')->references('custom_id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discussion_room_members');
    }
};
