<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('discussion_rooms', function (Blueprint $table) {
            $table->id();
            $table->string('title', 120);
            $table->string('category', 60)->nullable();
            $table->text('description')->nullable();
            $table->string('creator_id', 255);
            $table->timestamp('last_message_at')->nullable();
            $table->timestamps();

            $table->index('creator_id');
            $table->index('category');
            $table->index('last_message_at');

            $table->foreign('creator_id')->references('custom_id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discussion_rooms');
    }
};
