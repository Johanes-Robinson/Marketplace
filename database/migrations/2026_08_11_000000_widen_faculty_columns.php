<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Perlebar kolom Faculty supaya bisa menampung nama jurusan lengkap
     * (mis. "Desain Komunikasi Visual") yang tadinya varchar(10).
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('Faculty', 255)->nullable()->change();
        });

        Schema::table('lecturers', function (Blueprint $table) {
            $table->string('Faculty', 255)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('Faculty', 10)->nullable()->change();
        });

        Schema::table('lecturers', function (Blueprint $table) {
            $table->string('Faculty', 10)->nullable()->change();
        });
    }
};
