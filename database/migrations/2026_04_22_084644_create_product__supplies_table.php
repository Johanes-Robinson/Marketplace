<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_supplies', function (Blueprint $table) {
            $table->string('ProductID', 6);
            $table->string('ShopID', 6);
            $table->integer('Quantity');
            $table->decimal('Price', 15, 2);

            $table->primary(['ProductID', 'ShopID']);

            $table->foreign('ProductID')
                  ->references('ProductID')
                  ->on('product_catalogs')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            $table->foreign('ShopID')
                  ->references('ShopID')
                  ->on('shops')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_supplies');
    }
};