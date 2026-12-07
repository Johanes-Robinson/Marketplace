<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trainers', function (Blueprint $table) {
            $table->string('TrainingID', 6);
            $table->string('LecturerID', 5);

            $table->primary(['TrainingID', 'LecturerID']);

            $table->foreign('TrainingID')
                  ->references('TrainingID')
                  ->on('trainings')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            $table->foreign('LecturerID')
                  ->references('LecturerID')
                  ->on('lecturers')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trainers');
    }
};