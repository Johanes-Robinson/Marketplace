<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shops', function (Blueprint $table) {
            $table->string('ShopID', 6)->primary();
            $table->string('Shopname', 100);
            $table->string('SellerID', 6);
            $table->timestamps();

            $table->foreign('SellerID')
                  ->references('SellerID')
                  ->on('sellers')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shops');
    }
};