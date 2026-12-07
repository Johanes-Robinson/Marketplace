<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Sebelumnya harga disimpan dobel: product_catalogs.Price (kolom lama) dan
     * product_supplies.Price (harga per toko). Sekarang satu sumber saja, yaitu
     * product_supplies.Price, dan kolom lama dihapus.
     */
    public function up(): void
    {
        if (! Schema::hasTable('product_catalogs') || ! Schema::hasColumn('product_catalogs', 'Price')) {
            return;
        }

        // Jaga-jaga: produk yang belum punya baris supply dibuatkan dulu
        // supaya harganya tidak hilang saat kolom lama dihapus.
        $orphans = DB::table('product_catalogs')
            ->leftJoin('product_supplies', function ($join) {
                $join->on('product_catalogs.ProductID', '=', 'product_supplies.ProductID')
                    ->on('product_catalogs.ShopID', '=', 'product_supplies.ShopID');
            })
            ->whereNull('product_supplies.ProductID')
            ->whereNotNull('product_catalogs.ShopID')
            ->select('product_catalogs.ProductID', 'product_catalogs.ShopID', 'product_catalogs.Price')
            ->get();

        foreach ($orphans as $orphan) {
            DB::table('product_supplies')->insert([
                'ProductID' => $orphan->ProductID,
                'ShopID' => $orphan->ShopID,
                'Quantity' => 0,
                'Price' => $orphan->Price ?? 0,
            ]);
        }

        Schema::table('product_catalogs', function (Blueprint $table) {
            $table->dropColumn('Price');
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('product_catalogs') || Schema::hasColumn('product_catalogs', 'Price')) {
            return;
        }

        Schema::table('product_catalogs', function (Blueprint $table) {
            $table->decimal('Price', 15, 2)->nullable()->after('Productname');
        });

        foreach (DB::table('product_supplies')->select('ProductID', 'Price')->get() as $row) {
            DB::table('product_catalogs')
                ->where('ProductID', $row->ProductID)
                ->update(['Price' => $row->Price]);
        }
    }
};
