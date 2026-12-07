<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lecturers', function (Blueprint $table) {
            $table->string('LecturerID', 5)->primary();
            $table->string('Username', 100);
            $table->string('Email', 100)->unique();
            $table->string('Phone', 20)->nullable();
            $table->string('Faculty', 10)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lecturers');
    }
};
