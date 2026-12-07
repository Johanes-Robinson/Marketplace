<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trainings', function (Blueprint $table) {
            $table->string('session_status', 20)->default('open')->after('Description');
            $table->timestamp('closed_at')->nullable()->after('session_status');
        });

        Schema::table('registers', function (Blueprint $table) {
            $table->string('attendance_status', 20)->nullable()->after('SellerID');
            $table->timestamp('attended_at')->nullable()->after('attendance_status');
            $table->string('marked_by', 5)->nullable()->after('attended_at');
            $table->timestamp('marked_at')->nullable()->after('marked_by');
        });

        // Pertahankan data lama sebagai sesi yang sudah selesai dan hadir.
        DB::table('trainings')->update([
            'session_status' => 'closed',
            'closed_at' => now(),
        ]);

        DB::table('registers')->update([
            'attendance_status' => 'present',
            'attended_at' => now(),
            'marked_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::table('registers', function (Blueprint $table) {
            $table->dropColumn(['attendance_status', 'attended_at', 'marked_by', 'marked_at']);
        });

        Schema::table('trainings', function (Blueprint $table) {
            $table->dropColumn(['session_status', 'closed_at']);
        });
    }
};
