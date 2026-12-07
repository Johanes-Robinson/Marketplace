<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buyers', function (Blueprint $table) {
            $table->string('BuyerID', 6)->primary();
            $table->string('Username', 100);
            $table->string('Email', 100)->unique();
            $table->string('Phone', 20)->nullable();
            $table->string('Role', 50);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buyers');
    }
};