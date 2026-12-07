<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trainings', function (Blueprint $table) {
            $table->string('LecturerID', 5)->after('TrainingID');

            $table->foreign('LecturerID')
                  ->references('LecturerID') 
                  ->on('lecturers')          
                  ->onDelete('cascade');     
        });
    }

    public function down(): void
    {
        Schema::table('trainings', function (Blueprint $table) {
            $table->dropForeign(['LecturerID']);
            $table->dropColumn('LecturerID');
        });
    }
};
