<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->string('type', 30); // buyer_seller | seller_lecturer
            $table->string('participant_one', 255);
            $table->string('participant_two', 255);
            $table->string('order_id', 19)->nullable();
            $table->timestamp('last_message_at')->nullable();
            $table->timestamps();

            // Peserta selalu diurutkan, jadi satu pasangan = satu percakapan.
            $table->unique(['type', 'participant_one', 'participant_two'], 'conversations_pair_unique');
            $table->index('participant_one');
            $table->index('participant_two');

            $table->foreign('participant_one')->references('custom_id')->on('users')->cascadeOnDelete();
            $table->foreign('participant_two')->references('custom_id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};
