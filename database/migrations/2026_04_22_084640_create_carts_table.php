<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->string('CartID', 6)->primary();
            $table->string('ProductID', 6);
            $table->integer('Quantity');
            $table->string('BuyerID', 6);
            $table->timestamps();

            $table->foreign('ProductID')
                  ->references('ProductID')
                  ->on('product_catalogs')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            $table->foreign('BuyerID')
                  ->references('BuyerID')
                  ->on('buyers')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};