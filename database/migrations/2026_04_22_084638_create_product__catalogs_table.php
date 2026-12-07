<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_catalogs', function (Blueprint $table) {
            $table->string('ProductID', 6)->primary();
            $table->string('Productname', 100);
            $table->text('ProductDescription')->nullable();
            $table->string('ProductCategory', 100)->nullable();
            $table->string('PictureURL', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_catalogs');
    }
};
