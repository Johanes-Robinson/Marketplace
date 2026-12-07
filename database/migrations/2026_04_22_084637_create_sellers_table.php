<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sellers', function (Blueprint $table) {
            $table->string('SellerID', 6)->primary();
            $table->string('Username', 100);
            $table->string('Email', 100)->unique();
            $table->string('PhoneNumber', 20)->nullable();
            $table->string('Role', 50);
            $table->boolean('Certified')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sellers');
    }
};