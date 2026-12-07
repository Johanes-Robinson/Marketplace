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
        Schema::table('shops', function (Blueprint $table) {
            if (!Schema::hasColumn('shops', 'Description')) {
                $table->text('Description')->after('Shopname')->nullable();
            }
            if (!Schema::hasColumn('shops', 'Logo')) {
                $table->string('Logo')->after('Description')->nullable();
            }
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shops', function (Blueprint $table) {
            if (Schema::hasColumn('shops', 'Logo')) {
                $table->dropColumn('Logo');
            }
            if (Schema::hasColumn('shops', 'Description')) {
                $table->dropColumn('Description');
            }
        });
    }
};
