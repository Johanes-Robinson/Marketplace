<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seller_daily_targets', function (Blueprint $table) {
            $table->id();
            $table->string('seller_id', 255)->unique();
            $table->string('type', 20)->default('orders'); // orders | revenue
            $table->unsignedBigInteger('target_value');
            $table->boolean('reminder_enabled')->default(true);
            // Penanda supaya pengingat & ucapan hanya dikirim sekali per hari.
            $table->date('last_reminded_on')->nullable();
            $table->date('last_celebrated_on')->nullable();
            $table->timestamps();

            $table->foreign('seller_id')->references('custom_id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seller_daily_targets');
    }
};
