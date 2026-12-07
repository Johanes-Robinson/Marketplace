<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Satu order bisa terdiri dari beberapa baris (satu baris per produk).
     * order_id mengelompokkan baris-baris tersebut.
     */
    public function up(): void
    {
        if (! Schema::hasTable('transactions') || Schema::hasColumn('transactions', 'order_id')) {
            return;
        }

        Schema::table('transactions', function (Blueprint $table) {
            $table->string('order_id', 19)->nullable()->after('transactionID');
            $table->index('order_id');
        });

        // Data lama hanya punya transactionID, jadi kita pakai itu sebagai order_id.
        DB::table('transactions')
            ->whereNull('order_id')
            ->update(['order_id' => DB::raw('transactionID')]);
    }

    public function down(): void
    {
        if (! Schema::hasTable('transactions') || ! Schema::hasColumn('transactions', 'order_id')) {
            return;
        }

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex(['order_id']);
            $table->dropColumn('order_id');
        });
    }
};
