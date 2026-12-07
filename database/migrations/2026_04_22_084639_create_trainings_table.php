<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trainings', function (Blueprint $table) {
            $table->string('TrainingID', 6)->primary();
            $table->string('Topic', 50);
            $table->dateTime('Schedule');
            $table->string('Locations', 50)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trainings');
    }
};