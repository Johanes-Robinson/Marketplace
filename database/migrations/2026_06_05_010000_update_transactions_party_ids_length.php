<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        if (!Schema::hasTable('transactions')) {
            return;
        }

        try {
            Schema::table('transactions', function (Blueprint $table) {
                $table->dropForeign(['buyerID']);
                $table->dropForeign(['SellerID']);
            });
        } catch (Throwable) {
        }

        DB::statement('ALTER TABLE transactions MODIFY buyerID VARCHAR(6) NOT NULL');
        DB::statement('ALTER TABLE transactions MODIFY SellerID VARCHAR(6) NOT NULL');

        Schema::table('transactions', function (Blueprint $table) {
            $table->foreign('buyerID')
                ->references('BuyerID')
                ->on('buyers')
                ->onDelete('restrict')
                ->onUpdate('cascade');

            $table->foreign('SellerID')
                ->references('SellerID')
                ->on('sellers')
                ->onDelete('restrict')
                ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        if (!Schema::hasTable('transactions')) {
            return;
        }

        try {
            Schema::table('transactions', function (Blueprint $table) {
                $table->dropForeign(['buyerID']);
                $table->dropForeign(['SellerID']);
            });
        } catch (Throwable) {
        }

        DB::statement('ALTER TABLE transactions MODIFY buyerID VARCHAR(5) NOT NULL');
        DB::statement('ALTER TABLE transactions MODIFY SellerID VARCHAR(5) NOT NULL');

        Schema::table('transactions', function (Blueprint $table) {
            $table->foreign('buyerID')
                ->references('BuyerID')
                ->on('buyers')
                ->onDelete('restrict')
                ->onUpdate('cascade');

            $table->foreign('SellerID')
                ->references('SellerID')
                ->on('sellers')
                ->onDelete('restrict')
                ->onUpdate('cascade');
        });
    }
};
