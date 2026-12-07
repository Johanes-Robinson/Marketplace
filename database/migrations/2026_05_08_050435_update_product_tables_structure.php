<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    // 1. Tambah ShopID di Catalog (Biar tau ini produk "milik" toko siapa)
    Schema::table('product_catalogs', function (Blueprint $table) {
        if (!Schema::hasColumn('product_catalogs', 'ShopID')) {
            $table->string('ShopID')->after('PictureURL')->nullable();
        }
    });

    // 2. Mantepin tabel Supply (Pivot Many-to-Many)
    Schema::table('product_supplies', function (Blueprint $table) {
        // Pastikan ada Price dan Quantity di sini sesuai logic lo
        if (!Schema::hasColumn('product_supplies', 'Price')) {
            $table->decimal('Price', 15, 2)->after('ProductID');
        }
        if (!Schema::hasColumn('product_supplies', 'Quantity')) {
            $table->integer('Quantity')->after('Price')->default(0);
        }
    });
}
        public function down(): void{
            
        }
};
