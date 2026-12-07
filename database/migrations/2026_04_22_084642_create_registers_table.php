<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registers', function (Blueprint $table) {
            $table->string('TrainingID', 6);
            $table->string('SellerID', 6);

            $table->primary(['TrainingID', 'SellerID']);

            $table->foreign('TrainingID')
                  ->references('TrainingID')
                  ->on('trainings')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            $table->foreign('SellerID')
                  ->references('SellerID')
                  ->on('sellers')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registers');
    }
};